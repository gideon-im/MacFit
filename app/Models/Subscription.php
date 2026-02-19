<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    protected $fillable = [
        'id', 
        'user_id', 
        'bundles_id', 
        'timestamp'
        ];
}
