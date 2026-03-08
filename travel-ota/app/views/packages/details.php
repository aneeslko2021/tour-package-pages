<section class="section">
    <h1><?= e($package['title']); ?></h1>
    <p><?= e($package['destination_name']); ?> • <?= (int) $package['duration_days']; ?>D/<?= (int) $package['duration_nights']; ?>N</p>

    <div class="gallery">
        <?php foreach ($images as $image): ?>
            <img src="<?= e($image['image_path']); ?>" alt="<?= e($image['alt_text']); ?>" loading="lazy">
        <?php endforeach; ?>
    </div>

    <div class="split">
        <article>
            <h2>Highlights</h2>
            <p><?= nl2br(e($package['highlights'])); ?></p>
            <h2>Day-wise Itinerary</h2>
            <?php foreach ($itinerary as $day): ?>
                <p><strong>Day <?= (int) $day['day_number']; ?> – <?= e($day['title']); ?></strong><br><?= e($day['description']); ?></p>
            <?php endforeach; ?>
            <h2>Inclusions</h2>
            <ul><?php foreach ($inclusions as $item): ?><li><?= e($item); ?></li><?php endforeach; ?></ul>
            <h2>Exclusions</h2>
            <ul><?php foreach ($exclusions as $item): ?><li><?= e($item); ?></li><?php endforeach; ?></ul>
            <h2>Travel Tips & Cancellation Policy</h2>
            <p><?= nl2br(e($package['travel_tips'] ?? 'Carry valid ID and arrive early at departure points.')); ?></p>
        </article>

        <aside class="booking-panel" data-adult-price="<?= (float) $package['adult_price']; ?>" data-child-price="<?= (float) $package['child_price']; ?>" data-infant-price="<?= (float) $package['infant_price']; ?>">
            <h3>Book this package</h3>
            <form id="bookingForm">
                <input type="hidden" name="_csrf" value="<?= csrf_token(); ?>">
                <input type="hidden" name="package_id" value="<?= (int) $package['id']; ?>">
                <label>Travel Date <input type="date" name="travel_date" required></label>
                <label>Adults <input type="number" min="1" name="adults" value="1"></label>
                <label>Children <input type="number" min="0" name="children" value="0"></label>
                <label>Infants <input type="number" min="0" name="infants" value="0"></label>
                <label>Name <input type="text" name="customer_name" required></label>
                <label>Email <input type="email" name="email" required></label>
                <label>Phone <input type="tel" name="phone" required></label>
                <label>Special Request <textarea name="special_request"></textarea></label>
                <input type="hidden" name="total_price" id="totalPriceInput">
                <div id="priceBreakdown"></div>
                <button type="submit">Confirm Booking</button>
            </form>
            <div id="bookingMessage" role="status"></div>
        </aside>
    </div>

    <section><h2>Map Location</h2><iframe src="<?= e($package['map_embed_url']); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe></section>
</section>
