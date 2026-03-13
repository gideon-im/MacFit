<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Symfony\Component\HttpKernel\Bundle\Bundle;

class Subscription extends Model
{
    protected $fillable = [
        'user_id',
        'bundle_id'
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function bundle(){
        return $this->belongsTo(Bundle::class);
    }
}