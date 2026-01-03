<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LetterType extends Model
{
    use HasFactory;

    protected $fillable = [
        'code', 'name', 'description', 'requirements', 'processing_days', 'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function letterSubmissions()
    {
        return $this->hasMany(LetterSubmission::class);
    }
}
