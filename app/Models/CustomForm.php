<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomForm extends Model
{
    use HasFactory;

   protected $fillable = [
        'form_name',
        'template_mode',
        'master_module_category_id',
        'master_table_dynamic_id',
        'f_active',
    ];
     public function fieldCustomForms()
    {
        return $this->hasMany(FieldCustomForm::class, 'custom_id');
    }
    public function category()
    {
        return $this->belongsTo(MasterModuleCategory::class, 'master_module_category_id');
    }
     public function masterTable()
    {
        return $this->belongsTo(MasterTableDynamic::class, 'master_table_dynamic_id');
    }
}
