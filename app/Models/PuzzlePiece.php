<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PuzzlePiece extends Model
{
    protected $fillable = [

        'puzzle_id',
        'piece_image',
        'correct_order'

    ];

    public function puzzle()
    {
        return $this->belongsTo(Puzzle::class);
    }
}