<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LetterLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'letter_submission_id', 'user_id', 'action', 'description'
    ];

    public function letterSubmission()
    {
        return $this->belongsTo(LetterSubmission::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
