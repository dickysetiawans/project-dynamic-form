<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectPembayaranDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'keterangan',
        'percent_pembayaran',
        'harga_pembayaran',
        'pot_dp',         // 🆕 
        'dpp',            // 🆕
        'percent_ppn',    // 🆕 
        'ppn_k',          // 🆕 
    ];
}
