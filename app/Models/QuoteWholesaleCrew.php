<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuoteWholesaleCrew extends Model
{
    protected $table = 'b0808_crew';

    protected $fillable = ['station_name', 'skill_name', 'overtime_ok', 'language_name', 'shift_name', 'hours_week'];

    protected $casts = ['overtime_ok' => 'boolean'];
}
