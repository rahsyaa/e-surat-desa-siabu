<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Models\LetterSubmission;
use App\Models\LetterType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class LetterSubmissionController extends Controller
{
    public function index()
    {
        $letterTypes = LetterType::where('is_active', true)->get();

        return view('warga.letters.index', compact('letterTypes'));
    }

    public function create($letterTypeId)
    {
        $letterType = LetterType::findOrFail($letterTypeId);
        $user = auth()->user();

        return view('warga.letters.create', compact('letterType', 'user'));
    }

    public function store(Request $request, $letterTypeId)
    {
        $letterType = LetterType::findOrFail($letterTypeId);

        $rules = [
            'attachments.*' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ];

        // Dynamic validation based on letter type
        switch ($letterType->code) {
            case 'SKU':
                $rules['business_name'] = 'required|string';
                $rules['business_type'] = 'required|string';
                break;
            case 'SKD':
                // Domisili - no additional fields needed
                break;
            case 'SKTM':
                $rules['purpose'] = 'required|string';
                break;
            case 'SKBK':
                // Berkelakuan Baik - no additional fields
                break;
            case 'SKLH':
                $rules['event_type'] = 'required|string';
                $rules['event_date'] = 'required|date';
                $rules['event_location'] = 'required|string';
                $rules['owner_name'] = 'required|string';
                break;
            case 'SKP':
                $rules['jewelry_type'] = 'required|string';
                $rules['jewelry_weight'] = 'required|numeric';
                $rules['store_name'] = 'required|string';
                break;
            case 'SKPS':
                $rules['purpose'] = 'required|string';
                break;
        }

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $formData = $request->except(['_token', 'attachments']);

        // Handle file uploads
        $attachments = [];
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('attachments', 'public');
                $attachments[] = [
                    'name' => $file->getClientOriginalName(),
                    'path' => $path
                ];
            }
        }

        $submission = LetterSubmission::create([
            'submission_number' => LetterSubmission::generateSubmissionNumber(),
            'user_id' => auth()->id(),
            'letter_type_id' => $letterTypeId,
            'form_data' => $formData,
            'attachments' => $attachments,
            'status' => 'pending',
        ]);

        $submission->addLog('created', 'Pengajuan surat dibuat');

        return redirect()->route('warga.letters.history')
            ->with('success', 'Pengajuan surat berhasil dibuat!');
    }

    public function history()
    {
        $submissions = auth()->user()->letterSubmissions()
            ->with(['letterType', 'verifier', 'approver'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('warga.letters.history', compact('submissions'));
    }

    public function show($id)
    {
        $submission = auth()->user()->letterSubmissions()
            ->with(['letterType', 'verifier', 'approver', 'logs.user'])
            ->findOrFail($id);

        return view('warga.letters.show', compact('submission'));
    }

    public function download($id)
    {
        $submission = auth()->user()->letterSubmissions()->findOrFail($id);

        if ($submission->status !== 'completed' || !$submission->generated_file) {
            return redirect()->back()
                ->with('error', 'Surat belum selesai atau belum tersedia untuk diunduh.');
        }

        $submission->addLog('downloaded', 'Surat diunduh');

        $path = storage_path('app/public/' . $submission->generated_file);

        if (!file_exists($path)) {
            return redirect()->back()->with('error', 'File surat tidak ditemukan.');
        }

        return response()->download($path);
    }
}
