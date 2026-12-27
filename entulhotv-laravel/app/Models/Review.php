<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = [
        'user_id',
        'filme_id',
        'texto',
        'estrelas'
    ];


    protected $table = 'reviews';
    public $timestamps = false;

}
