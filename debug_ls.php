<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->handle(Illuminate\Http\Request::capture());

$files = scandir(storage_path('app/public/letters'));
echo "Files in " . storage_path('app/public/letters') . ":\n";
foreach ($files as $file) {
    if ($file === '.' || $file === '..') continue;
    echo "'" . $file . "' (len: " . strlen($file) . ")\n";
}

$s = App\Models\LetterSubmission::where('submission_number', 'SUB-20260101-0001')->first();
echo "\nTarget filename from DB: '" . basename($s->generated_file) . "' (len: " . strlen(basename($s->generated_file)) . ")\n";
