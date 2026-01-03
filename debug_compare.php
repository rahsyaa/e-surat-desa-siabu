<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->handle(Illuminate\Http\Request::capture());

$p1 = storage_path('app/public');
$p2 = \Storage::disk('public')->path('');

echo "Path 1 (storage_path): " . $p1 . "\n";
echo "Path 2 (Storage disk): " . $p2 . "\n";

if ($p1 === $p2) {
    echo "MATCH\n";
} else {
    echo "MISMATCH\n";
}
