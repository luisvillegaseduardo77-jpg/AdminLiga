<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Team;

class ConsultasController extends Controller
{
    


public function index()
{
    $team = Team::with('players.goals')->get();
    return response()->json($team);
}




public function show($id)
{
    $team = Team::with('players')->find($id);

    return response()->json($team);
}




}

