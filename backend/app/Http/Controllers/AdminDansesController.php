<?php

namespace App\Http\Controllers;

use App\Models\Dance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AdminDansesController extends Controller
{
    public function index()
    {
        $dances = Dance::paginate(15);
        return view('admin.danses.index', compact('dances'));
    }

    public function create()
    {
        return view('admin.danses.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'actif' => 'boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        Dance::create($request->all());

        return redirect()->route('admin.danses')
            ->with('success', 'Danse créée avec succès.');
    }

    public function show(Dance $dance)
    {
        return view('admin.danses.show', compact('dance'));
    }

    public function edit(Dance $dance)
    {
        return view('admin.danses.edit', compact('dance'));
    }

    public function update(Request $request, Dance $dance)
    {
        $validator = Validator::make($request->all(), [
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'actif' => 'boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $dance->update($request->all());

        return redirect()->route('admin.danses')
            ->with('success', 'Danse mise à jour avec succès.');
    }

    public function destroy(Dance $dance)
    {
        $dance->delete();

        return redirect()->route('admin.danses')
            ->with('success', 'Danse supprimée avec succès.');
    }
}
