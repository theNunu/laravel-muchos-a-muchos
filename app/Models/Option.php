<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Option extends Model
{
    
    protected $fillable = ['name'];

    public function roles(){
        return $this->belongsToMany(Option::class, 'option_role');

    }
}
