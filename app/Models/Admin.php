<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable; // بدل Model
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use Notifiable;

    protected $table = 'admins';
    protected $guarded = [];
    protected $hidden = ['password'];

    public function country()
    {
        return $this->belongsTo(Countrie::class, 'country_id');
    }
}

