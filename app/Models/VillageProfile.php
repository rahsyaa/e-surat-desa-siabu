<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VillageProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'village_name', 'district', 'regency', 'province', 'postal_code',
        'phone', 'email', 'address', 'vision', 'mission', 'description',
        'logo', 'village_head_name', 'village_head_nip'
    ];

    public function getFullAddressAttribute()
    {
        return "{$this->village_name}, {$this->district}, {$this->regency}, {$this->province} {$this->postal_code}";
    }
}