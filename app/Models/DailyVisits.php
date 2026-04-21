<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailyVisits extends Model
{
    protected $fillable = [
        'visit_date',
         'visit_count'
         ];
}
