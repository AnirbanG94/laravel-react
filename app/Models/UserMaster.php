<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class UserMaster extends Authenticatable
{
    use Notifiable;

    protected $table = 'user_masters'; // your table name
    protected $fillable = ['name', 'email', 'password']; // allow mass assignment
    protected $hidden = ['password'];
}
