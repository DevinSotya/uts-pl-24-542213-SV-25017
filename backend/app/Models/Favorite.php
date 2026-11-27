<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Favorite extends Model
{
    const UPDATED_AT = null; // favorit tidak pernah diubah, sesuai erd.md

    protected $fillable = ['user_id', 'book_id'];
}