<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\LetterSubmission;
use App\Services\LetterGeneratorService;
use Illuminate\Http\Request;

class LetterVerificationController extends Controller
{
    protected $letterGenerator;

    public function __construct(LetterGeneratorService $letterGenerator)
    {
        $this->letterGenerator = $letterGenerator;
    }

    public function index(Request $request)
    {
        $query = LetterSubmission::with(['user', 'letterType']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('letter_type')) {
            $query->where('letter_type_id', $request->letter_type);
        }

        $submissions = $query->orderBy('created_at', 'desc')->paginate(15);
        
        return view('staff.letters.index', compact('submissions'));
    }

    public function show($id)
    {
        $submission = LetterSubmission::with(['user', 'letterType', 'logs.user'])
            ->findOrFail($id);
        
        return view('staff.letters.show', compact('submission'));
    }

    public function verify(Request $request, $id)
    {
        $submission = LetterSubmission::findOrFail($id);

        if ($submission->status !== 'pending') {
            return redirect()->back()
                ->with('error', 'Surat ini sudah diverifikasi.');
        }

        $submission->update([
            'status' => 'verified',
            'verified_by' => auth()->id(),
            'verified_at' => now(),
        ]);

        $submission->addLog('verified', 'Surat diverifikasi oleh staff');

        return redirect()->back()
            ->with('success', 'Surat berhasil diverifikasi!');
    }

    public function reject(Request $request, $id)
    {
        $request->validate([
            'rejection_reason' => 'required|string'
        ]);

        $submission = LetterSubmission::findOrFail($id);

        $submission->update([
            'status' => 'rejected',
            'rejection_reason' => $request->rejection_reason,
            'verified_by' => auth()->id(),
            'verified_at' => now(),
        ]);

        $submission->addLog('rejected', 'Surat ditolak: ' . $request->rejection_reason);

        return redirect()->back()
            ->with('success', 'Surat berhasil ditolak!');
    }

    public function print($id)
    {
        $submission = LetterSubmission::with(['user', 'letterType'])->findOrFail($id);

        if ($submission->status !== 'approved') {
            return redirect()->back()
                ->with('error', 'Surat belum disetujui Kepala Desa.');
        }

        // Generate letter PDF
        $pdfPath = $this->letterGenerator->generate($submission);

        $submission->update([
            'generated_file' => $pdfPath,
            'status' => 'completed'
        ]);

        $submission->addLog('printed', 'Surat dicetak oleh staff');

        return redirect()->back()
            ->with('success', 'Surat berhasil dicetak!');
    }
}