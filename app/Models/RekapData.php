<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RekapData extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'rekap_data';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nrp',
        'nama_mahasiswa',
        'department_id',
        'nama_program',
        'jenis_program',
        'universitas_mitra',
    ];

    /**
     * Get the department that owns the rekap data
     */
    public function department()
    {
        return $this->belongsTo(Department::class);
    }
}
