<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Team;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function index()
    {
        return response()->json(Team::latest()->get());
    }

    public function show(Team $team)
    {
        return response()->json($team);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'      => ['required', 'string', 'max:255'],
            'position'  => ['required', 'string', 'max:255'],
            'location'  => ['required', 'string', 'max:255'],
            'image_url' => ['required', 'string', 'max:2048'], // bisa path lokal atau URL penuh
        ]);

        $team = Team::create($data);

        return response()->json($team, 201);
    }

    public function update(Request $request, Team $team)
    {
        $data = $request->validate([
            'name'      => ['sometimes', 'required', 'string', 'max:255'],
            'position'  => ['sometimes', 'required', 'string', 'max:255'],
            'location'  => ['sometimes', 'required', 'string', 'max:255'],
            'image_url' => ['sometimes', 'required', 'string', 'max:2048'],
        ]);

        $team->update($data);

        return response()->json($team);
    }

    public function destroy(Team $team)
    {
        $team->delete();

        return response()->json(['message' => 'Team deleted']);
    }
}





