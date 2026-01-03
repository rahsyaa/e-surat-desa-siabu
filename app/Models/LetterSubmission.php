<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LetterSubmission extends Model
{
    use HasFactory;

    protected $fillable = [
        'submission_number', 'user_id', 'letter_type_id', 'form_data',
        'attachments', 'status', 'rejection_reason', 'verified_by',
        'verified_at', 'approved_by', 'approved_at', 'letter_number',
        'generated_file'
    ];

    protected $casts = [
        'form_data' => 'array',
        'attachments' => 'array',
        'verified_at' => 'datetime',
        'approved_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function letterType()
    {
        return $this->belongsTo(LetterType::class);
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function logs()
    {
        return $this->hasMany(LetterLog::class);
    }

    public function addLog($action, $description = null)
    {
        return $this->logs()->create([
            'user_id' => auth()->id(),
            'action' => $action,
            'description' => $description,
        ]);
    }

    public static function generateSubmissionNumber()
    {
        $date = now()->format('Ymd');
        $count = self::whereDate('created_at', now())->count() + 1;
        return "SUB-{$date}-" . str_pad($count, 4, '0', STR_PAD_LEFT);
    }

    public static function generateLetterNumber($letterTypeCode)
    {
        $count = self::whereNotNull('letter_number')->count() + 1;
        return str_pad($count, 3, '0', STR_PAD_LEFT);
    }
}

