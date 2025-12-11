<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class TeamController extends Controller
{
    public function index()
    {
        $teams = Team::query()
            ->orderBy('sort_order')
            ->orderByDesc('created_at')
            ->get();

        return response()->json($teams);
    }

    public function show(Team $team)
    {
        return response()->json($team);
    }

    /**
     * Endpoint khusus untuk anggota aktif.
     */
    public function active()
    {
        $teams = Team::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderByDesc('created_at')
            ->get();

        return response()->json($teams);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'      => ['required', 'string', 'max:255'],
            'position'  => ['required', 'string', 'max:255'],
            'location'  => ['required', 'string', 'max:255'],
            'image_url' => ['required', 'string', 'max:2048'], // bisa path lokal atau URL penuh
            'is_active' => ['sometimes', 'boolean'],
            'sort_order' => ['sometimes', 'integer'],
        ]);

        $team = Team::create(array_merge([
            'is_active' => true,
            'sort_order' => 0,
        ], $data));

        return response()->json($team, 201);
    }

    public function update(Request $request, Team $team)
    {
        $data = $request->validate([
            'name'      => ['sometimes', 'required', 'string', 'max:255'],
            'position'  => ['sometimes', 'required', 'string', 'max:255'],
            'location'  => ['sometimes', 'required', 'string', 'max:255'],
            'image_url' => ['sometimes', 'required', 'string', 'max:2048'],
            'is_active' => ['sometimes', 'boolean'],
            'sort_order' => ['sometimes', 'integer'],
        ]);

        $team->update($data);

        return response()->json($team);
    }

    public function destroy(Team $team)
    {
        $team->delete();

        return response()->json(['message' => 'Team deleted'], Response::HTTP_OK);
    }
}





