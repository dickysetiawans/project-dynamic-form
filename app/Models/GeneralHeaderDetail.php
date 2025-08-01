<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GeneralHeaderDetail extends Model
{
    use HasFactory;
    protected $fillable = [
        'project_id',
        'general_headers_id',
        'keterangan',
        'dp_atau_hutang_uang_muka_proyek',
        'ppnk',
        'piutang_atau_bank',
        'total',
    ];

    // Relasi ke general header
    public function generalHeader()
    {
        return $this->belongsTo(GeneralHeader::class, 'general_headers_id');
    }

    // Relasi ke project
    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
