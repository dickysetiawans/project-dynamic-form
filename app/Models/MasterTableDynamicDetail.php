<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterTableDynamicDetail extends Model
{
    use HasFactory;
     protected $fillable = [
        'master_table_dynamic_id',
        'nama_field',
        'nama_field_caption',
        'tipe',
        'base_on_table_id',
        'base_on_value_field_id',
    ];
    public function master()
    {
        return $this->belongsTo(MasterTableDynamic::class, 'master_table_dynamic_id');
    }
}
