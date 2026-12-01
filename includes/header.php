<?php
declare(strict_types=1);

require_once __DIR__ . '/functions.php';

$pageTitle = $pageTitle ?? (setting('hotel_name', 'Hotel JS Grand Inn') . ' | AC & Non-AC Rooms in Vrindavan');
$pageDescription = $pageDescription ?? 'Experience comfortable AC & Non-AC accommodation, delicious dining and warm 24/7 hospitality at Hotel JS Grand Inn, S-2/89 Rukmani Vihar, Near Gol Chowk, Vrindavan.';
$canonicalPath = $canonicalPath ?? '';
$canonicalUrl = full_url($canonicalPath);
$ogImage = $ogImage ?? full_url('assets/images/hero-hotel.jpg');
$ogType = $ogType ?? 'website';
$breadcrumbs = $breadcrumbs ?? [];
$currentPage = $currentPage ?? '';

$hotelName = setting('hotel_name', 'Hotel JS Grand Inn');
$phonePrimary = setting('phone_primary', '+91 84343 43410');
$phoneHref = 'tel:' . preg_replace('/[^+\d]/', '', $phonePrimary);
$emailPrimary = setting('email_primary', 'info@jsgrandinn.example');
$addressLine = setting('hotel_address', 'S-2/89, Rukmani Vihar, Near Gol Chowk, Vrindavan - 281121');
$cityRegion = setting('city_region', 'Vrindavan');
$postalCode = setting('postal_code', '281121');
$ga4Id = trim(setting('ga4_measurement_id', ''));
$gscCode = trim(setting('gsc_verification_code', ''));

// LodgingBusiness / Hotel JSON-LD Schema (only factual / configured details, no fake ratings)
$hotelSchema = [
    '@context'    => 'https://schema.org',
    '@type'       => 'Hotel',
    'name'        => $hotelName,
    'description' => $pageDescription,
    'url'         => full_url(''),
    'telephone'   => $phonePrimary,
    'email'       => $emailPrimary,
    'image'       => $ogImage,
    'checkinTime' => setting('check_in_time', '12:00 PM'),
    'checkoutTime'=> setting('check_out_time', '11:00 AM'),
    'address'     => [
        '@type'           => 'PostalAddress',
        'streetAddress'   => $addressLine,
        'addressLocality' => $cityRegion,
        'addressRegion'   => 'Uttar Pradesh',
        'postalCode'      => $postalCode,
        'addressCountry'  => 'IN',
    ],
];

$sameAs = array_values(array_filter([
    setting('facebook_url', ''),
    setting('instagram_url', ''),
    setting('twitter_url', ''),
    setting('youtube_url', ''),
]));
if (!empty($sameAs)) {
    $hotelSchema['sameAs'] = $sameAs;
}

$breadcrumbSchema = null;
if (!empty($breadcrumbs)) {
    $items = [];
    foreach ($breadcrumbs as $idx => $crumb) {
        $items[] = [
            '@type'    => 'ListItem',
            'position' => $idx + 1,
            'name'     => $crumb['label'],
            'item'     => full_url($crumb['url'] ?? ''),
        ];
    }
    $breadcrumbSchema = [
        '@context'        => 'https://schema.org',
        '@type'           => 'BreadcrumbList',
        'itemListElement' => $items,
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($pageDescription) ?>">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="<?= e($canonicalUrl) ?>">

<?php if ($gscCode !== ''): ?>
    <meta name="google-site-verification" content="<?= e($gscCode) ?>">
<?php endif; ?>

    <!-- Open Graph -->
    <meta property="og:site_name" content="<?= e($hotelName) ?>">
    <meta property="og:title" content="<?= e($pageTitle) ?>">
    <meta property="og:description" content="<?= e($pageDescription) ?>">
    <meta property="og:type" content="<?= e($ogType) ?>">
    <meta property="og:url" content="<?= e($canonicalUrl) ?>">
    <meta property="og:image" content="<?= e($ogImage) ?>">
    <meta property="og:locale" content="en_IN">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= e($pageTitle) ?>">
    <meta name="twitter:description" content="<?= e($pageDescription) ?>">
    <meta name="twitter:image" content="<?= e($ogImage) ?>">

    <!-- Performance: Preconnect Fonts & CDNs -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS & Font Awesome 6 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet" crossorigin="anonymous">

    <!-- Custom Minified Theme CSS -->
    <link href="<?= e(asset_url('assets/css/style.min.css')) ?>?v=1.0.2" rel="stylesheet">

    <!-- Structured Data (Hotel & Breadcrumbs) -->
    <script type="application/ld+json"><?= json_encode($hotelSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
<?php if ($breadcrumbSchema !== null): ?>
    <script type="application/ld+json"><?= json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
<?php endif; ?>

<?php if ($ga4Id !== ''): ?>
    <!-- Google Analytics 4 -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=<?= e($ga4Id) ?>"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', '<?= e($ga4Id) ?>');
    </script>
<?php endif; ?>

    <script>
        window.JSG_CONFIG = {
            baseUrl: <?= json_encode(rtrim(url(''), '/')) ?>,
            whatsappNumber: <?= json_encode(whatsapp_digits(setting('whatsapp_number'))) ?>,
            hotelName: <?= json_encode($hotelName) ?>,
            currency: <?= json_encode(setting('price_currency_symbol', '₹')) ?>,
            ga4Enabled: <?= $ga4Id !== '' ? 'true' : 'false' ?>
        };
    </script>
</head>
<body class="bg-cream">
<?php require __DIR__ . '/navbar.php'; ?>
