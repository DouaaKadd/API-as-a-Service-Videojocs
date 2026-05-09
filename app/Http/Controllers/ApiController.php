<?php

namespace App\Http\Controllers;

use App\Models\Videojocs;
use Illuminate\Http\Request;

class ApiController extends Controller
{
    public function index()
    {
        $videojocs = Videojocs::all();

        return response()->json($videojocs);
    }

    public function show($id)
    {
        $videojoc = Videojocs::find($id);

        if (!$videojoc) {
            return response()->json(['message' => 'Videojoc no trobat'], 404);
        }

        return response()->json($videojoc);
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'title' => 'required|string',
                'author' => 'required|string',
            ]);

            $videojoc = new Videojocs();
            $videojoc->title = $request->input('title');
            $videojoc->author = $request->input('author');
            $videojoc->save();

            return response()->json($videojoc, 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error en crear el videojoc'], 500);
        }
    }

    public function destroy($id)
    {
        $videojoc = Videojocs::find($id);

        if (!$videojoc) {
            return response()->json(['message' => 'Videojoc no trobat'], 404);
        }

        $videojoc->delete();

        return response()->json(['message' => 'Videojoc eliminat'], 200);
    }
}
