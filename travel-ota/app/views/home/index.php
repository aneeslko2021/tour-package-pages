<section class="hero">
    <div>
        <h1>Discover unforgettable tour packages</h1>
        <p>Search destination-based itineraries with transparent pricing.</p>
        <form class="hero-search" action="/packages" method="get">
            <input name="destination" placeholder="Search destination">
            <button type="submit">Explore</button>
        </form>
    </div>
</section>

<section class="section">
    <h2>Featured Tour Packages</h2>
    <div class="grid cards">
        <?php foreach ($featured as $item): ?>
            <article class="card">
                <img src="<?= e($item['thumbnail'] ?? '/images/default-package.jpg'); ?>" alt="<?= e($item['title']); ?>" loading="lazy">
                <div class="card-body">
                    <h3><?= e($item['title']); ?></h3>
                    <p><?= (int) $item['duration_days']; ?>D / <?= (int) $item['duration_nights']; ?>N • <?= e($item['destination_name']); ?></p>
                    <strong>From ₹<?= number_format((float) $item['adult_price'], 0); ?></strong>
                    <a href="/packages/<?= e($item['slug']); ?>" class="btn">View details</a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<section class="section split">
    <div><h2>Popular destinations</h2><p>Goa, Kashmir, Bali, Dubai and more.</p></div>
    <div><h2>Special offers</h2><p>Early bird savings and festive departures.</p></div>
    <div><h2>Customer reviews</h2><p>4.8/5 based on verified bookings.</p></div>
    <div><h2>Why choose us</h2><p>24x7 support, curated stays and easy cancellation.</p></div>
</section>

<section class="section newsletter">
    <h2>Get package alerts</h2>
    <form>
        <input type="email" placeholder="Enter email">
        <button type="button">Subscribe</button>
    </form>
</section>
