<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Option extends Model
{

    protected $fillable = ['name'];

    public function roles(){
        return $this->belongsToMany(Role::class, 'option_role');
    }

    // public function roles()
    // {
    //     return $this->belongsToMany(Role::class, 'option_role', 'option_id', 'role_id');
    // }
}
