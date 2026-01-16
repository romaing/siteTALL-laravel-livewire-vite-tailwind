<?php

namespace App\Http\Controllers;

use App\Models\Soiree;
use Illuminate\Http\Request;

class SoireeController extends Controller
{
    public function index()
    {
        $soirees = Soiree::AVenir()
            ->ouvert()
            ->with('professeurs')
            ->orderBy('date')
            ->get();

        return view('soirees.index', compact('soirees'));
    }

    public function show(Soiree $soiree)
    {
        $soiree->load('professeurs');
        return view('soirees.show', compact('soiree'));
    }
}
