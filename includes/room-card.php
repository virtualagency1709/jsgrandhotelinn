<?php
declare(strict_types=1);
/** Expects $room array from get_active_rooms(). */
$waRoomMsg = build_whatsapp_booking_message(['room_type' => $room['category']]);
?>
<div class="room-card reveal-up">
    <div class="room-img-wrap">
        <a href="<?= e(room_url($room['slug'])) ?>">
            <img src="<?= e(asset_url($room['primary_image'])) ?>" alt="<?= e($room['primary_alt']) ?>" loading="lazy">
        </a>
        <span class="room-category-badge"><?= e($room['category']) ?></span>
    </div>
    <div class="p-4 d-flex flex-column flex-grow-1">
        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
            <h3 class="h4 mb-0 fw-bold text-navy">
                <a href="<?= e(room_url($room['slug'])) ?>" class="text-decoration-none text-navy"><?= e($room['name']) ?></a>
            </h3>
            <div class="text-end flex-shrink-0">
                <div class="room-price-tag lh-1"><?= e(format_price($room['price_per_night'])) ?></div>
                <small class="text-muted" style="font-size:0.75rem;">per night</small>
            </div>
        </div>

        <p class="text-muted small mb-3"><?= e($room['short_description']) ?></p>

        <div class="d-flex flex-wrap gap-2 mb-3">
            <span class="room-meta-pill"><i class="fa-solid fa-bed text-gold"></i><?= e($room['bed_info']) ?></span>
            <span class="room-meta-pill"><i class="fa-solid fa-users text-gold"></i>Up to <?= (int) $room['max_guests'] ?> Guests</span>
            <?php if (!empty($room['room_size'])): ?>
                <span class="room-meta-pill"><i class="fa-solid fa-maximize text-gold"></i><?= e($room['room_size']) ?></span>
            <?php endif; ?>
        </div>

        <?php if (!empty($room['amenities'])): ?>
            <div class="mb-3 pt-2 border-top">
                <div class="row g-1 small text-muted">
                    <?php foreach (array_slice($room['amenities'], 0, 4) as $am): ?>
                        <div class="col-6 text-truncate">
                            <i class="<?= e($am['icon_class']) ?> text-gold me-1"></i><?= e($am['amenity_name']) ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <div class="mt-auto d-flex gap-2 pt-2">
            <a href="<?= e(room_url($room['slug'])) ?>" class="btn btn-navy btn-sm flex-grow-1 py-2 fw-semibold">
                View Details
            </a>
            <a href="<?= e(url('booking.php?category=' . rawurlencode($room['category']))) ?>" class="btn btn-gold btn-sm flex-grow-1 py-2 fw-semibold">
                Enquire Now
            </a>
            <a href="<?= e(whatsapp_url($waRoomMsg)) ?>" target="_blank" rel="noopener" class="btn btn-outline-success btn-sm px-3 py-2 jsg-track-whatsapp" title="Enquire on WhatsApp" aria-label="Enquire <?= e($room['name']) ?> on WhatsApp">
                <i class="fa-brands fa-whatsapp"></i>
            </a>
        </div>
    </div>
</div>
