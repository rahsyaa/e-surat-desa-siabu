<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\LetterSubmission;
use App\Models\LetterType;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = LetterSubmission::with(['user', 'letterType']);

        // Filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('letter_type_id')) {
            $query->where('letter_type_id', $request->letter_type_id);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $submissions = $query->orderBy('created_at', 'desc')->paginate(20);
        $letterTypes = LetterType::all();

        // Statistics
        $stats = [
            'total' => $query->count(),
            'pending' => (clone $query)->where('status', 'pending')->count(),
            'verified' => (clone $query)->where('status', 'verified')->count(),
            'approved' => (clone $query)->where('status', 'approved')->count(),
            'completed' => (clone $query)->where('status', 'completed')->count(),
            'rejected' => (clone $query)->where('status', 'rejected')->count(),
        ];

        return view('staff.reports.index', compact('submissions', 'letterTypes', 'stats'));
    }

    public function exportPdf(Request $request)
    {
        $query = LetterSubmission::with(['user', 'letterType']);

        // Apply same filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('letter_type_id')) {
            $query->where('letter_type_id', $request->letter_type_id);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $submissions = $query->orderBy('created_at', 'desc')->get();

        $pdf = Pdf::loadView('staff.reports.pdf', [
            'submissions' => $submissions,
            'filters' => $request->all(),
            'generatedAt' => now()->format('d F Y H:i:s')
        ]);

        return $pdf->download('laporan-pengajuan-surat-' . now()->format('Y-m-d') . '.pdf');
    }

    public function exportExcel(Request $request)
    {
        $query = LetterSubmission::with(['user', 'letterType']);

        // Apply filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('letter_type_id')) {
            $query->where('letter_type_id', $request->letter_type_id);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $submissions = $query->orderBy('created_at', 'desc')->get();

        // Create CSV
        $filename = 'laporan-pengajuan-surat-' . now()->format('Y-m-d') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($submissions) {
            $file = fopen('php://output', 'w');
            
            // Header
            fputcsv($file, [
                'No. Pengajuan',
                'NIK',
                'Nama',
                'Jenis Surat',
                'Tanggal Ajukan',
                'Status',
                'Diverifikasi Oleh',
                'Disetujui Oleh',
                'No. Surat'
            ]);

            // Data
            foreach ($submissions as $submission) {
                fputcsv($file, [
                    $submission->submission_number,
                    $submission->user->nik,
                    $submission->user->name,
                    $submission->letterType->name,
                    $submission->created_at->format('d/m/Y H:i'),
                    ucfirst($submission->status),
                    $submission->verifier ? $submission->verifier->name : '-',
                    $submission->approver ? $submission->approver->name : '-',
                    $submission->letter_number ?? '-'
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}