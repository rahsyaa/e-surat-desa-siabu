<?php

namespace App\Services;

use App\Models\LetterSubmission;
use App\Models\VillageProfile;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class LetterGeneratorService
{
    public function generate(LetterSubmission $submission)
    {
        $village = VillageProfile::first();
        $user = $submission->user;
        $letterType = $submission->letterType;
        $formData = $submission->form_data;

        $data = [
            'submission' => $submission,
            'village' => $village,
            'user' => $user,
            'letterType' => $letterType,
            'formData' => $formData,
            'letterNumber' => $submission->letter_number,
            'date' => Carbon::now()->locale('id')->isoFormat('D MMMM YYYY'),
            'day' => Carbon::now()->locale('id')->isoFormat('dddd'),
        ];

        $template = $this->getTemplate($letterType->code);
        
        $pdf = Pdf::loadView("letters.templates.{$template}", $data);
        $pdf->setPaper('A4', 'portrait');
        
        $filename = "surat_{$letterType->code}_{$submission->submission_number}.pdf";
        $path = "letters/{$filename}";
        
        if (!\Storage::disk('public')->exists('letters')) {
            \Storage::disk('public')->makeDirectory('letters');
        }
        
        \Storage::disk('public')->put($path, $pdf->output());
        
        return $path;
    }

    private function getTemplate($code)
    {
        $templates = [
            'SKU' => 'surat_keterangan_usaha',
            'SKD' => 'surat_keterangan_domisili',
            'SKTM' => 'surat_keterangan_tidak_mampu',
            'SKBK' => 'surat_keterangan_berkelakuan_baik',
            'SKLH' => 'surat_keterangan_lapor_hajatan',
            'SKP' => 'surat_keterangan_perhiasan',
            'SKPS' => 'surat_keterangan_pengantar_skck',
        ];

        return $templates[$code] ?? 'default';
    }
}