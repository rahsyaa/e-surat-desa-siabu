<?php

use App\Models\LetterSubmission;
use Illuminate\Support\Facades\Storage;

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
);

try {
    $s = LetterSubmission::where('submission_number', 'SUB-20260101-0001')->firstOrFail();
    echo "DB Generated File: '" . $s->generated_file . "'\n";

    $exists = Storage::disk('public')->exists($s->generated_file);
    echo "Storage::exists result: " . ($exists ? 'TRUE' : 'FALSE') . "\n";

    $fullPath = Storage::disk('public')->path($s->generated_file);
    echo "Full Path: " . $fullPath . "\n";

    if (file_exists($fullPath)) {
        echo "file_exists on Full Path: TRUE\n";
        echo "File Size: " . filesize($fullPath) . " bytes\n";
    } else {
        echo "file_exists on Full Path: FALSE\n";
    }

    $symlinkTarget = readlink('public/storage');
    // echo "Symlink Target: " . $symlinkTarget . "\n";
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage();
}
