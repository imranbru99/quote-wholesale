<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuoteWholesaleDiary extends Model
{
    protected $table = 'b0808_diary';

    protected $fillable = ['owner_name', 'location_name', 'follow_up_on', 'severity', 'attachment_ref', 'diary_note'];

    protected $casts = ['follow_up_on' => 'date'];
}
