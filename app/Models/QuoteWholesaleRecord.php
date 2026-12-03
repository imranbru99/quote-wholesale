<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuoteWholesaleRecord extends Model
{
    protected $table = 'b0808_record';

    protected $fillable = ['quote_no', 'prospect_name', 'margin_pct', 'pick_note', 'handler_name', 'balance_due'];

    protected $casts = ['balance_due' => 'decimal:2'];
}
