<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuoteWholesaleParty extends Model
{
    protected $table = 'b0808_party';

    protected $fillable = ['account_name', 'contact_name', 'channel_name', 'window_start', 'approved_flag', 'external_ref'];

    protected $casts = ['window_start' => 'datetime', 'approved_flag' => 'boolean'];
}
