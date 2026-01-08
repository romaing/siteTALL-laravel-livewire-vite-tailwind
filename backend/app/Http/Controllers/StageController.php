<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Stage;

class StageController extends Controller
{
    public function index()
    {
        return view('stages.index');
    }

    public function show(Stage $stage)
    {
        return view('stages.show', compact('stage'));
    }
}
