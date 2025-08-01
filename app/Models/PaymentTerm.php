<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentTerm extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'project_contract_id', 'term_name', 'percentage', 'value',
        'due_date', 'payment_date', 'status'
    ];

    public function contract() {
        return $this->belongsTo(ProjectContract::class, 'project_contract_id');
    }
}
