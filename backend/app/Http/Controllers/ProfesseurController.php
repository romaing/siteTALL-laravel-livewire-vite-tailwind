<?php

namespace App\Http\Controllers;

class ProfesseurController extends Controller
{
    public function index()
    {
        return view('professeurs');
    }
}
