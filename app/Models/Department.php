<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'faculty',
    ];

    /**
     * Get all users belonging to this department
     */
    public function users()
    {
        return $this->hasMany(User::class);
    }

    /**
     * Get all rekap data for this department
     */
    public function rekapData()
    {
        return $this->hasMany(RekapData::class);
    }
}
