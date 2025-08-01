<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterModuleCategory extends Model
{
    use HasFactory;
    protected $fillable = [
        'nama_category',
    ];
    public function form()
    {
        return $this->hasMany(CustomForm::class, 'master_module_category_id');
    }
}
 