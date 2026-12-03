<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuoteWholesaleSupply extends Model
{
    protected $table = 'b0808_supply';

    protected $fillable = ['sku_code', 'preferred', 'warehouse_name', 'supply_note', 'tax_number', 'currency_code'];

    protected $casts = ['preferred' => 'boolean'];
}
