<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quote extends Model
{
    protected $fillable = ['text', 'author'];

    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }
}
