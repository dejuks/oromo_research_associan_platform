<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    //
     protected $fillable = ['name', 'code'];

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_roles');
    }
}
