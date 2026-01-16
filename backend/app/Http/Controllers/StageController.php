<?php

namespace App\Http\Controllers;

use App\Models\Stage;

class StageController extends Controller
{
    public function index()
    {
        $stages = Stage::AVenir()
            ->ouvert()
            ->with('professeur')
            ->orderBy('date_debut')
            ->get();

        return view('stages.index', compact('stages'));
    }

    public function show(Stage $stage)
    {
        return view('stages.show', compact('stage'));
    }
}
