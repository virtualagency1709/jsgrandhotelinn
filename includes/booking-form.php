<?php
declare(strict_types=1);

$selectedCategory = $selectedCategory ?? 'AC Rooms';
$formSource = $formSource ?? 'website';
$todayDate = date('Y-m-d');
$tomorrowDate = date('Y-m-d', strtotime('+1 day'));
$categories = ['AC Rooms', 'Non-AC Rooms', 'Deluxe Rooms', 'Family Rooms'];
?>
<form class="jsg-booking-form" method="post" action="<?= e(url('api/submit-booking.php')) ?>" novalidate>
    <?= csrf_field() ?>
    <input type="hidden" name="source" value="<?= e($formSource) ?>">
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label fw-semibold small text-navy">Guest Name <span class="text-danger">*</span></label>
            <input type="text" name="guest_name" class="form-control" placeholder="Enter your full name" required maxlength="120">
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold small text-navy">Mobile Number <span class="text-danger">*</span></label>
            <input type="tel" name="mobile" class="form-control" placeholder="e.g. +91 98XXXXXXXX" required maxlength="25">
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold small text-navy">Email Address</label>
            <input type="email" name="email" class="form-control" placeholder="Optional email for confirmation" maxlength="150">
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold small text-navy">Room Category <span class="text-danger">*</span></label>
            <select name="room_category" class="form-select" required>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= e($cat) ?>" <?= $selectedCategory === $cat ? 'selected' : '' ?>><?= e($cat) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold small text-navy">Check-in Date <span class="text-danger">*</span></label>
            <input type="date" name="check_in_date" class="form-control" min="<?= e($todayDate) ?>" value="<?= e($todayDate) ?>" required>
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold small text-navy">Check-out Date <span class="text-danger">*</span></label>
            <input type="date" name="check_out_date" class="form-control" min="<?= e($tomorrowDate) ?>" value="<?= e($tomorrowDate) ?>" required>
        </div>
        <div class="col-4">
            <label class="form-label fw-semibold small text-navy">Adults <span class="text-danger">*</span></label>
            <input type="number" name="adults" class="form-control" min="1" max="20" value="2" required>
        </div>
        <div class="col-4">
            <label class="form-label fw-semibold small text-navy">Children</label>
            <input type="number" name="children" class="form-control" min="0" max="20" value="0">
        </div>
        <div class="col-4">
            <label class="form-label fw-semibold small text-navy">Rooms <span class="text-danger">*</span></label>
            <input type="number" name="num_rooms" class="form-control" min="1" max="20" value="1" required>
        </div>
        <div class="col-12">
            <label class="form-label fw-semibold small text-navy">Special Requirements</label>
            <textarea name="special_requirements" class="form-control" rows="2" placeholder="Early check-in request, ground floor preference, meal notes, etc." maxlength="1000"></textarea>
        </div>
        <div class="col-12 d-flex flex-column flex-sm-row gap-2 pt-1">
            <button type="submit" class="btn btn-gold fw-semibold px-4 py-2 flex-grow-1">
                <i class="fa-solid fa-paper-plane me-2"></i>Submit Booking Enquiry
            </button>
            <a href="<?= e(whatsapp_url(build_whatsapp_booking_message(['room_type' => $selectedCategory]))) ?>" target="_blank" rel="noopener" class="btn btn-outline-success fw-semibold px-3 py-2 jsg-track-whatsapp">
                <i class="fa-brands fa-whatsapp me-1"></i>Enquire via WhatsApp
            </a>
        </div>
        <div class="col-12">
            <p class="text-muted mb-0" style="font-size:0.78rem;">
                <i class="fa-solid fa-circle-info text-gold me-1"></i>Submitting sends an availability enquiry to our front desk. Bookings are confirmed directly by our team.
            </p>
            <div class="jsg-form-feedback"></div>
        </div>
    </div>
</form>
