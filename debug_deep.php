<?php

use App\Models\LetterSubmission;
use Illuminate\Support\Facades\Storage;

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
);

$s = LetterSubmission::where('submission_number', 'SUB-20260101-0001')->firstOrFail();
$relativePath = $s->generated_file;
echo "Relative Path: '" . $relativePath . "'\n";

$disk = Storage::disk('public');
$root = $disk->path('');
echo "Disk Root: '" . $root . "'\n";

$fullPath = $disk->path($relativePath);
echo "Full Path: '" . $fullPath . "'\n";

if (file_exists($fullPath)) {
    echo "file_exists(Full Path): YES\n";
} else {
    echo "file_exists(Full Path): NO\n";
    echo "Checking parent directory contents:\n";
    $dir = dirname($fullPath);
    if (is_dir($dir)) {
        echo "Dir '$dir' exists. Contents:\n";
        $files = scandir($dir);
        foreach ($files as $f) {
            echo " - '$f'\n";
            if ($f === basename($relativePath)) {
                echo "   MATCH FOUND! Differences?\n";
                echo "   Target hex: " . bin2hex(basename($relativePath)) . "\n";
                echo "   Found hex : " . bin2hex($f) . "\n";
            }
        }
    } else {
        echo "Dir '$dir' does NOT exist.\n";
    }
}
