<?php

namespace App\Http\Controllers;

class FacController extends Controller
{
    /**
     * Display the FAC page.
     */
    public function index(): \Illuminate\Contracts\View\View
    {
        return view('fac.index');
    }
}
