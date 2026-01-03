<?php

use App\Models\LetterSubmission;
use App\Services\LetterGeneratorService;
use Illuminate\Support\Facades\Storage;

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
);

// Manual script logic
try {
    echo "Searching for submission...\n";
    $s = LetterSubmission::where('submission_number', 'SUB-20260101-0001')->firstOrFail();
    echo 'Found Submission ID: ' . $s->id . "\n";

    $g = app(LetterGeneratorService::class);
    $path = $g->generate($s);
    echo 'Generated PDF at: ' . $path . "\n";

    if (Storage::disk('public')->exists($path)) {
        echo "File verification: PASSED\n";
    } else {
        echo "File verification: FAILED\n";
    }
} catch (\Exception $e) {
    echo 'Error: ' . $e->getMessage() . "\n";
    echo $e->getTraceAsString();
}
