<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Team;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function index()
    {
        return view('teams.index');
    }

    public function create()
    {
        return view('teams.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:teams',
        ]);

        $team = Team::create($request->all());

        return redirect()->route('teams.index')->with('message', 'Equipo creado con éxito.');
    }

    public function edit(Team $team)
    {
        return view('teams.edit', compact('team'));
    }

    public function update(Request $request, Team $team)
    {
        $request->validate([
            'name' => 'required|unique:teams,name,' . $request->id,
        ]);

        $team->update($request->all());

        return redirect()->route('teams.index')->with('message', 'Equipo actualizado con éxito.');
    }
}
