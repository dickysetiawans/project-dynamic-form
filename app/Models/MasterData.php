<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterData extends Model
{
    use HasFactory;
    protected $fillable = [
        'kas',
        'bank',
        'piutang_usaha',
        'piutang_pemegang_saham',
        'progress_penjualan',
        'piutang_self_loader',
        'piutang_karyawan',
        'piutang_lain_lain',
        'pengambilan_sementara',
    ];
}

