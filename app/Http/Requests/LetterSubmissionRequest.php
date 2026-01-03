<?php

// File: app/Http/Requests/LetterSubmissionRequest.php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LetterSubmissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role === 'warga';
    }

    public function rules(): array
    {
        $letterType = $this->route('letterType');
        
        $rules = [
            'attachments.*' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ];

        // Dynamic rules based on letter type
        switch ($letterType) {
            case 1: // SKU
                $rules['business_name'] = 'required|string|max:255';
                $rules['business_type'] = 'required|string|max:255';
                $rules['purpose'] = 'nullable|string';
                break;
            
            case 3: // SKTM
                $rules['purpose'] = 'required|string';
                break;
            
            case 5: // SKLH
                $rules['event_type'] = 'required|string';
                $rules['event_date'] = 'required|date';
                $rules['event_day'] = 'required|string';
                $rules['event_location'] = 'required|string';
                $rules['owner_name'] = 'required|string';
                $rules['entertainment_type'] = 'nullable|string';
                break;
            
            case 6: // SKP
                $rules['jewelry_type'] = 'required|string';
                $rules['jewelry_weight'] = 'required|numeric|min:0';
                $rules['store_name'] = 'required|string';
                break;
            
            case 7: // SKPS
                $rules['purpose'] = 'required|string';
                break;
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'business_name.required' => 'Nama usaha wajib diisi',
            'business_type.required' => 'Jenis usaha wajib diisi',
            'event_date.required' => 'Tanggal acara wajib diisi',
            'event_location.required' => 'Lokasi acara wajib diisi',
            'jewelry_type.required' => 'Jenis perhiasan wajib diisi',
            'jewelry_weight.required' => 'Berat perhiasan wajib diisi',
            'jewelry_weight.numeric' => 'Berat perhiasan harus berupa angka',
            'store_name.required' => 'Nama toko wajib diisi',
            'attachments.*.max' => 'Ukuran file maksimal 5MB',
            'attachments.*.mimes' => 'File harus berformat PDF, JPG, JPEG, atau PNG',
        ];
    }
}
