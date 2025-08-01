<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FieldCustomForm extends Model
{
    use HasFactory;
    protected $fillable = [
        'custom_id', 
        'field_name',
        'field_caption',
        'type',
        'f_readonly',
        'f_hidden',
        'f_show_in_list',
    ];
}
