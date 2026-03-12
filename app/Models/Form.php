<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Form extends Model
{
    protected $fillable = [
    'text',
    'email',
    'gender',
    'hobbies',
    'country',
    'file'
];
}
