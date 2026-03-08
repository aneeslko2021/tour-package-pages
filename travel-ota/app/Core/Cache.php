<?php

declare(strict_types=1);

namespace App\Core;

class Cache
{
    private string $dir;
    private int $ttl;

    public function __construct(int $ttl = 300)
    {
        $config = require __DIR__ . '/../../config/app.php';
        $this->dir = __DIR__ . '/../../storage/cache';
        $this->ttl = $ttl ?: (int) $config['cache_ttl'];
    }

    public function remember(string $key, callable $callback): mixed
    {
        $file = $this->dir . '/' . md5($key) . '.cache';
        if (file_exists($file) && (time() - filemtime($file)) < $this->ttl) {
            return unserialize((string) file_get_contents($file));
        }
        $value = $callback();
        file_put_contents($file, serialize($value), LOCK_EX);
        return $value;
    }
}
