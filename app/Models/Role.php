<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    //

    protected $fillable = ['name', 'description'];

    public function options()
    {
        return $this->belongsToMany(Option::class, 'option_role'); //relacionar a model Option
    }

    // public function options()
    // {
    //     return $this->belongsToMany(Option::class, 'option_role', 'option_id', 'role_id');
    // }
}
