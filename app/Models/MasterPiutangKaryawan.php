<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterPiutangKaryawan extends Model
{
    use HasFactory;
     protected $fillable = [
        'nama',
    ];
}
