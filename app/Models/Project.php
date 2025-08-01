<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
     use HasFactory;

    protected $fillable = [
        'project_name',
        'total_nilai_kontrak',
        'percent_material',
        'harga_material',
        'percent_jasa',
        'harga_jasa',
        'percent_retensi',
        'harga_retensi',
        'percent_dp',
        'harga_dp',
    ];

    public function contract() {
        return $this->hasOne(ProjectContract::class);
    }
    public function cashFlows() {
        return $this->hasMany(ProjectCash::class);
    }
    public function expenses() {
        return $this->hasMany(ProjectExpense::class);
    }

    public function detail_pembayaran()
    {
        return $this->hasMany(ProjectPembayaranDetail::class, 'project_id');
    }

    public function detail_material()
    {
        return $this->hasMany(ProjectMaterialDetail::class, 'project_id');
    }

    public static function boot()
    {
        parent::boot();

        static::deleting(function ($project) {
            $project->detail_pembayaran()->delete();
            $project->detail_material()->delete();
        });
    }
    public function generalHeader() {
        return $this->hasOne(GeneralHeader::class, 'project_id');
    }
    public function generalHeaderDetail() {
        return $this->hasMany(GeneralHeaderDetail::class, 'project_id');
    }
}
