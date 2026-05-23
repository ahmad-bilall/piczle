<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Puzzle;

class PuzzleApiController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Puzzle List API
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $puzzles = Puzzle::with('pieces')
            ->where('status', 'active')
            ->latest()
            ->get();

        $data = [];

        foreach ($puzzles as $puzzle) {

            $pieces = [];

            foreach ($puzzle->pieces as $piece) {

                $pieces[] = [

                    'id' => $piece->id,

                    'image' => asset($piece->piece_image),

                    'correct_order' => $piece->correct_order

                ];
            }

            $data[] = [

                'id' => $puzzle->id,

                'title' => $puzzle->title,

                'main_image' => asset($puzzle->image),

                'grid_size' => 3,

                // 'total_blocks' => 8,

                // 'empty_block_position' => 9,

                'pieces' => $pieces

            ];
        }

        return response()->json([

            'status' => true,

            'message' => 'Puzzle List Fetch Successfully',

            'data' => $data

        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Single Puzzle API
    |--------------------------------------------------------------------------
    */

public function show($id)
{
    $puzzle = Puzzle::with('pieces')
        ->where('id', $id)
        ->where('status', 'active')
        ->first();

    if (!$puzzle) {

        return response()->json([

            'status' => false,

            'message' => 'Puzzle Not Found',

            'data' => null

        ], 404);
    }

    $pieces = [];

    foreach ($puzzle->pieces as $piece) {

        $pieces[] = [

            'id' => $piece->id,

            'image' => asset($piece->piece_image),

            'correct_order' => $piece->correct_order

        ];
    }

    return response()->json([

        'status' => true,

        'message' => 'Puzzle Details Fetch Successfully',

        'data' => [

            'id' => $puzzle->id,

            'title' => $puzzle->title,

            'main_image' => asset($puzzle->image),

            'grid_size' => 3,

            'total_blocks' => 8,

            'empty_block_position' => 9,

            'pieces' => $pieces

        ]

    ], 200);
}
}