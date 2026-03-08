<section class="section">
    <h1>Tour Packages</h1>
    <form class="filters" method="get">
        <input type="number" name="destination_id" placeholder="Destination ID" value="<?= e((string) ($filters['destination_id'] ?? '')); ?>">
        <input type="number" name="max_budget" placeholder="Max Budget" value="<?= e((string) ($filters['max_budget'] ?? '')); ?>">
        <input type="number" name="duration_days" placeholder="Duration (days)" value="<?= e((string) ($filters['duration_days'] ?? '')); ?>">
        <select name="theme">
            <option value="">Theme</option><option value="adventure">Adventure</option><option value="family">Family</option>
        </select>
        <select name="sort">
            <option value="popular">Popular</option>
            <option value="price_asc">Price low-high</option>
            <option value="price_desc">Price high-low</option>
        </select>
        <button>Apply</button>
    </form>

    <div class="grid cards">
        <?php foreach ($packages as $item): ?>
            <article class="card">
                <img src="<?= e($item['thumbnail'] ?? '/images/default-package.jpg'); ?>" alt="<?= e($item['title']); ?>" loading="lazy">
                <div class="card-body">
                    <h3><?= e($item['title']); ?></h3>
                    <p><?= e($item['destination_name']); ?> • <?= (int) $item['duration_days']; ?>D/<?= (int) $item['duration_nights']; ?>N</p>
                    <p>⭐ <?= number_format((float) ($item['avg_rating'] ?? 4.5), 1); ?></p>
                    <strong>Starting ₹<?= number_format((float) $item['adult_price'], 0); ?></strong>
                    <a href="/packages/<?= e($item['slug']); ?>" class="btn">View details</a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>
