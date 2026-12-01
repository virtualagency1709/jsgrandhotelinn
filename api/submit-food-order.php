<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['ok' => false, 'message' => 'Method not allowed.'], 405);
}

if (!verify_csrf($_POST['csrf_token'] ?? null)) {
    json_response(['ok' => false, 'message' => 'Your session expired. Please refresh the page and try again.'], 403);
}

$customerName = clean_str($_POST['customer_name'] ?? '', 120);
$roomNumber   = clean_str($_POST['room_number'] ?? '', 30);
$mobile       = clean_str($_POST['mobile'] ?? '', 25);
$instructions = clean_str($_POST['special_instructions'] ?? '', 600);
$itemsRaw     = $_POST['items_json'] ?? '[]';

if (mb_strlen($customerName) < 2) {
    json_response(['ok' => false, 'message' => 'Please enter your name.'], 422);
}
if (!validate_mobile($mobile)) {
    json_response(['ok' => false, 'message' => 'Please enter a valid mobile number.'], 422);
}

$requestedItems = json_decode((string) $itemsRaw, true);
if (!is_array($requestedItems) || empty($requestedItems)) {
    json_response(['ok' => false, 'message' => 'Your order tray is empty.'], 422);
}

// Aggregate quantities by ID and fetch authoritative prices from DB
$qtyById = [];
foreach ($requestedItems as $entry) {
    if (!is_array($entry)) {
        continue;
    }
    $id = (int) ($entry['id'] ?? 0);
    $qty = max(1, min(50, (int) ($entry['quantity'] ?? 1)));
    if ($id > 0) {
        $qtyById[$id] = ($qtyById[$id] ?? 0) + $qty;
    }
}

if (empty($qtyById)) {
    json_response(['ok' => false, 'message' => 'No valid menu items found in your order.'], 422);
}

$pdo = get_pdo();
$placeholders = implode(',', array_fill(0, count($qtyById), '?'));
$stmt = $pdo->prepare("SELECT id, name, price, dietary_type FROM food_items WHERE id IN ($placeholders) AND is_available = 1");
$stmt->execute(array_keys($qtyById));
$dbItems = $stmt->fetchAll();

if (empty($dbItems)) {
    json_response(['ok' => false, 'message' => 'Selected menu items are currently unavailable.'], 422);
}

$orderLines = [];
$totalAmount = 0.0;
foreach ($dbItems as $item) {
    $qty = $qtyById[(int) $item['id']];
    $unitPrice = (float) $item['price'];
    $lineTotal = $unitPrice * $qty;
    $totalAmount += $lineTotal;
    $orderLines[] = [
        'food_item_id' => (int) $item['id'],
        'item_name'    => $item['name'],
        'dietary_type' => $item['dietary_type'],
        'unit_price'   => $unitPrice,
        'quantity'     => $qty,
        'line_total'   => $lineTotal,
    ];
}

$orderCode = generate_unique_code('JSGF');

try {
    $pdo->beginTransaction();

    $orderStmt = $pdo->prepare(
        'INSERT INTO food_orders (order_code, customer_name, room_number, mobile, special_instructions, total_amount, status)
         VALUES (:code, :name, :room, :mobile, :inst, :total, "New")'
    );
    $orderStmt->execute([
        ':code'   => $orderCode,
        ':name'   => $customerName,
        ':room'   => $roomNumber !== '' ? $roomNumber : null,
        ':mobile' => $mobile,
        ':inst'   => $instructions !== '' ? $instructions : null,
        ':total'  => $totalAmount,
    ]);

    $orderId = (int) $pdo->lastInsertId();

    $lineStmt = $pdo->prepare(
        'INSERT INTO food_order_items (order_id, food_item_id, item_name, dietary_type, unit_price, quantity, line_total)
         VALUES (:oid, :fid, :name, :diet, :price, :qty, :total)'
    );
    foreach ($orderLines as $line) {
        $lineStmt->execute([
            ':oid'   => $orderId,
            ':fid'   => $line['food_item_id'],
            ':name'  => $line['item_name'],
            ':diet'  => $line['dietary_type'],
            ':price' => $line['unit_price'],
            ':qty'   => $line['quantity'],
            ':total' => $line['line_total'],
        ]);
    }

    $pdo->commit();
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('Food order save failed: ' . $e->getMessage());
    json_response(['ok' => false, 'message' => 'Could not submit your food order. Please try again.'], 500);
}

$currency = setting('price_currency_symbol', '₹');
$summaryLines = [];
foreach ($orderLines as $line) {
    $summaryLines[] = sprintf(
        '- %s (%s) x %d = %s%s',
        $line['item_name'],
        $line['dietary_type'],
        $line['quantity'],
        $currency,
        number_format($line['line_total'], 0)
    );
}

$waMessage = "Hello JS Grand Inn Restaurant,\n\n"
    . "I would like to place a food order:\n"
    . "Order Ref: {$orderCode}\n"
    . "Guest Name: {$customerName}\n"
    . "Room Number: " . ($roomNumber !== '' ? $roomNumber : 'Dine-in / Pickup') . "\n"
    . "Mobile: {$mobile}\n\n"
    . "Order Summary:\n" . implode("\n", $summaryLines) . "\n\n"
    . "Total Amount: {$currency}" . number_format($totalAmount, 0) . "\n"
    . ($instructions !== '' ? "Special Instructions: {$instructions}\n" : '')
    . "\nPlease confirm preparation time.";

notify_admin_new_enquiry("[JS Grand Inn] New Food Order {$orderCode}", $waMessage);

json_response([
    'ok'           => true,
    'order_code'   => $orderCode,
    'total_amount' => $totalAmount,
    'whatsapp_url' => whatsapp_url($waMessage),
    'message'      => 'Your food order has been recorded! Click below if WhatsApp did not open automatically to send your order to our kitchen.',
]);
