<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Puzzle extends Model
{
    protected $fillable = [

        'title',
        'image',
        'status'

    ];

    public function pieces()
    {
        return $this->hasMany(PuzzlePiece::class);
    }
}