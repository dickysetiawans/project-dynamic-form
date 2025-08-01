<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterTableDynamic extends Model
{
    use HasFactory;
    protected $fillable = [
        'nama_table',
        'nama_caption_table',
        'sequense',
    ];
    public function details()
    {
        return $this->hasMany(MasterTableDynamicDetail::class, 'master_table_dynamic_id');
    }
}
