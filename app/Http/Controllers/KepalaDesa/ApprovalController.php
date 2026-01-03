<?php

namespace App\Http\Controllers\KepalaDesa;

use App\Http\Controllers\Controller;
use App\Models\LetterSubmission;
use Illuminate\Http\Request;

class ApprovalController extends Controller
{
    public function index(Request $request)
    {
        $query = LetterSubmission::with(['user', 'letterType'])
            ->where('status', 'verified');

        if ($request->filled('letter_type')) {
            $query->where('letter_type_id', $request->letter_type);
        }

        $submissions = $query->orderBy('created_at', 'desc')->paginate(15);
        
        return view('kepala-desa.approvals.index', compact('submissions'));
    }

    public function show($id)
    {
        $submission = LetterSubmission::with(['user', 'letterType', 'verifier', 'logs.user'])
            ->findOrFail($id);
        
        return view('kepala-desa.approvals.show', compact('submission'));
    }

    public function approve(Request $request, $id)
    {
        $submission = LetterSubmission::findOrFail($id);

        if ($submission->status !== 'verified') {
            return redirect()->back()
                ->with('error', 'Surat ini belum diverifikasi atau sudah diproses.');
        }

        // Generate letter number
        $letterNumber = LetterSubmission::generateLetterNumber($submission->letterType->code);

        $submission->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'letter_number' => $letterNumber,
        ]);

        $submission->addLog('approved', 'Surat disetujui oleh Kepala Desa');

        return redirect()->back()
            ->with('success', 'Surat berhasil disetujui!');
    }
}