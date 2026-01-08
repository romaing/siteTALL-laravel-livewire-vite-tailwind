<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dance;

class DanceController extends Controller
{
    public function show($slug)
    {
        // Récupérer la danse depuis la base de données
        $dance = Dance::where('slug', $slug)->where('active', true)->first();
        
        if (!$dance) {
            abort(404);
        }
        
        return view('danses.show', compact('dance'));
    }
    
    public function adminInfo()
    {
        return response()->json([
            'status' => 'Laravel server is running',
            'timestamp' => now(),
            'routes' => ['admin.cours', 'admin.danses', 'admin.stages']
        ]);
    }
    
    public function index()
    {
        // Pour une future page listant toutes les danses
        $dances = Dance::where('active', true)->orderBy('order')->get();
        return view('danses.index', compact('dances'));
    }
}