<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
        protected $fillable = ['title', 'body','email'];

         // --------- Set Mutator ---------
    // Capitalize first letter of title before saving
    public function setTitleAttribute($value)
    {
        $this->attributes['title'] = ucfirst($value);
    }
}


