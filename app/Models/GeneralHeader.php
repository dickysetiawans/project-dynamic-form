<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GeneralHeader extends Model
{
    use HasFactory;
    protected $fillable = [
        'project_id',
        'master_data_id',
        'general_name',
        'percent_ppnk',
        'nilai_ppnk',
        'total',
        'nilai_total_dp_general_headers',
        'percent_ppnk_jurnal_dp',
        'nilai_ppnk_jurnal_dp',
        'total_jurnal_dp',
    ];

    // Relasi ke project
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    // Relasi ke master data
    public function masterData()
    {
        return $this->belongsTo(MasterData::class);
    }

    // Relasi ke detail
    public function details()
    {
        return $this->hasMany(GeneralHeaderDetail::class, 'general_headers_id');
    }
}
