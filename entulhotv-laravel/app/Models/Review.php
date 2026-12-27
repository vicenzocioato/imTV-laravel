<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Usuario;

class Review extends Model
{
    protected $fillable = [
        'user_id',
        'filme_id',
        'texto',
        'estrelas'
    ];


    public function user()
{
    return $this->belongsTo(Usuario::class);
}

    protected $table = 'reviews';
    public $timestamps = false;

}
