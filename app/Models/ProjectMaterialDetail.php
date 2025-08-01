<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectMaterialDetail extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'project_id',
        'nama_material',
        'harga_pembayaran',
    ];
}
