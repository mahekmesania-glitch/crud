<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $fillable = ['name', 'password'];

    //fillable means these are the only fields we allow to be saved to the database when using create() or update()
    //if someone try to add admin=1 this won't be saved
    //as it protects from hacking
}
