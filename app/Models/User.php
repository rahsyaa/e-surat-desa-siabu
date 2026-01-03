<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
    'nik',
    'name',
    'email',
    'phone',
    'address',
    'rt',
    'password',
    'gender',
    'place_of_birth',
    'date_of_birth',
    'religion','role'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'date_of_birth' => 'date',
    ];

    public function letterSubmissions()
    {
        return $this->hasMany(LetterSubmission::class);
    }

    public function verifiedLetters()
    {
        return $this->hasMany(LetterSubmission::class, 'verified_by');
    }

    public function approvedLetters()
    {
        return $this->hasMany(LetterSubmission::class, 'approved_by');
    }

    public function letterLogs()
    {
        return $this->hasMany(LetterLog::class);
    }

    public function getFullAddressAttribute()
    {
        return "{$this->address}, RT{$this->rt}/RW{$this->rw}, {$this->village}, {$this->district}, {$this->regency}, {$this->province} {$this->postal_code}";
    }

    public function getAgeAttribute()
    {
        return $this->date_of_birth->age;
    }
}