<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectContract extends Model
{
    use HasFactory;
    protected $fillable = [
        'project_id', 'total_value', 'material_value', 'service_value',
        'dp_percent', 'dp_value', 'retention_percent', 'retention_value', 'retention_period'
    ];

    public function project() {
        return $this->belongsTo(Project::class);
    }
    public function terms() {
        return $this->hasMany(PaymentTerm::class);
    }
}
