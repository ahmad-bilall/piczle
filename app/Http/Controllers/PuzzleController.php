<?php

namespace App\Http\Controllers;

use App\Models\Puzzle;
use App\Models\PuzzlePiece;
use Illuminate\Http\Request;

class PuzzleController extends Controller
{
    public function index()
    {
        $puzzles = Puzzle::latest()->get();

        return view('puzzle.index', compact('puzzles'));
    }

    public function create()
    {
        return view('puzzle.create');
    }

    public function store(Request $request)
    {
        $request->validate([

            'title' => 'required',

            'image' => 'required|image|mimes:jpg,jpeg,png,webp',

            'status' => 'required'

        ]);

        if (!file_exists(public_path('uploads/puzzles'))) {

            mkdir(public_path('uploads/puzzles'), 0777, true);

        }

        if (!file_exists(public_path('uploads/puzzle-pieces'))) {

            mkdir(public_path('uploads/puzzle-pieces'), 0777, true);

        }

        $image = $request->file('image');

        $imageName = time() . '.' . $image->getClientOriginalExtension();

        $imagePath = 'uploads/puzzles/' . $imageName;

        $image->move(public_path('uploads/puzzles'), $imageName);

        $puzzle = Puzzle::create([

            'title' => $request->title,

            'image' => $imagePath,

            'status' => $request->status

        ]);

        $this->generatePuzzlePieces($puzzle);

        return redirect()
            ->route('puzzle.index')
            ->with('success', 'Puzzle Created Successfully');
    }

    private function generatePuzzlePieces($puzzle)
    {
        $fullPath = public_path($puzzle->image);

        $imageInfo = getimagesize($fullPath);

        switch ($imageInfo['mime']) {

            case 'image/jpeg':

                $img = imagecreatefromjpeg($fullPath);

                break;

            case 'image/png':

                $img = imagecreatefrompng($fullPath);

                break;

            case 'image/webp':

                $img = imagecreatefromwebp($fullPath);

                break;

            default:

                return;
        }

        $width = imagesx($img);

        $height = imagesy($img);

        $pieceWidth = floor($width / 3);

        $pieceHeight = floor($height / 3);

        $count = 1;

        for ($row = 0; $row < 3; $row++) {

            for ($col = 0; $col < 3; $col++) {

                $piece = imagecreatetruecolor(
                    $pieceWidth,
                    $pieceHeight
                );

                imagecopy(

                    $piece,
                    $img,
                    0,
                    0,
                    $col * $pieceWidth,
                    $row * $pieceHeight,
                    $pieceWidth,
                    $pieceHeight

                );

                $pieceName = time() . '_' . $count . '.jpg';

                $piecePath = 'uploads/puzzle-pieces/' . $pieceName;

                imagejpeg(
                    $piece,
                    public_path($piecePath)
                );

                PuzzlePiece::create([

                    'puzzle_id' => $puzzle->id,

                    'piece_image' => $piecePath,

                    'correct_order' => $count

                ]);

                imagedestroy($piece);

                $count++;
            }
        }

        imagedestroy($img);
    }

    public function edit($id)
    {
        $puzzle = Puzzle::findOrFail($id);

        return view('puzzle.edit', compact('puzzle'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([

            'title' => 'required',

            'status' => 'required'

        ]);

        $puzzle = Puzzle::findOrFail($id);

        $data = [

            'title' => $request->title,

            'status' => $request->status

        ];

        if ($request->hasFile('image')) {

            if (file_exists(public_path($puzzle->image))) {

                unlink(public_path($puzzle->image));

            }

            foreach ($puzzle->pieces as $piece) {

                if (file_exists(public_path($piece->piece_image))) {

                    unlink(public_path($piece->piece_image));

                }

                $piece->delete();
            }

            $image = $request->file('image');

            $imageName = time() . '.' . $image->getClientOriginalExtension();

            $imagePath = 'uploads/puzzles/' . $imageName;

            $image->move(public_path('uploads/puzzles'), $imageName);

            $data['image'] = $imagePath;
        }

        $puzzle->update($data);

        if ($request->hasFile('image')) {

            $this->generatePuzzlePieces($puzzle);
        }

        return redirect()
            ->route('puzzle.index')
            ->with('success', 'Puzzle Updated Successfully');
    }

    public function status($id)
    {
        $puzzle = Puzzle::findOrFail($id);

        $puzzle->status =
            $puzzle->status == 'active'
            ? 'inactive'
            : 'active';

        $puzzle->save();

        return back();
    }

    public function destroy($id)
    {
        $puzzle = Puzzle::findOrFail($id);

        if (file_exists(public_path($puzzle->image))) {

            unlink(public_path($puzzle->image));

        }

        foreach ($puzzle->pieces as $piece) {

            if (file_exists(public_path($piece->piece_image))) {

                unlink(public_path($piece->piece_image));

            }

            $piece->delete();
        }

        $puzzle->delete();

        return back()
            ->with('success', 'Puzzle Deleted Successfully');
    }

    public function show($id)
    {
        $puzzle = Puzzle::with('pieces')->findOrFail($id);

        return view('puzzle.show', compact('puzzle'));
    }
}