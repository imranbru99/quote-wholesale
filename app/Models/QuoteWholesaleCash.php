<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuoteWholesaleCash extends Model
{
    protected $table = 'b0808_cash';

    protected $fillable = ['reference_code', 'chase_on', 'approved_flag', 'issued_on', 'tax_amount', 'money_state'];

    protected $casts = ['chase_on' => 'date', 'approved_flag' => 'boolean', 'issued_on' => 'date', 'tax_amount' => 'decimal:2'];
}
