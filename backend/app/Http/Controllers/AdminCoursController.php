<?php

namespace App\Http\Controllers;

use App\Models\Cours;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AdminCoursController extends Controller
{
    public function index()
    {
        $cours = Cours::with('professeurs')->paginate(15);
        return view('admin.cours.index', compact('cours'));
    }

    public function create()
    {
        return view('admin.cours.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type_danse' => 'required|string|max:100',
            'niveau' => 'required|in:débutant,intermédiaire,avancé',
            'jour_semaine' => 'required|in:lundi,mardi,mercredi,jeudi,vendredi,samedi,dimanche',
            'heure_debut' => 'required|date_format:H:i',
            'heure_fin' => 'required|date_format:H:i|after:heure_debut',
            'lieu' => 'required|string|max:255',
            'adresse' => 'nullable|string|max:255',
            'ville' => 'nullable|string|max:100',
            'code_postal' => 'nullable|string|max:10',
            'prix_mensuel' => 'required|numeric|min:0',
            'prix_essai' => 'nullable|numeric|min:0',
            'actif' => 'boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $cours = Cours::create($request->all());

        return redirect()->route('admin.cours')
            ->with('success', 'Cours créé avec succès.');
    }

    public function show(Cours $cour)
    {
        $cour->load('professeurs');
        return view('admin.cours.show', compact('cour'));
    }

    public function edit(Cours $cour)
    {
        return view('admin.cours.edit', compact('cour'));
    }

    public function update(Request $request, Cours $cour)
    {
        $validator = Validator::make($request->all(), [
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type_danse' => 'required|string|max:100',
            'niveau' => 'required|in:débutant,intermédiaire,avancé',
            'jour_semaine' => 'required|in:lundi,mardi,mercredi,jeudi,vendredi,samedi,dimanche',
            'heure_debut' => 'required|date_format:H:i',
            'heure_fin' => 'required|date_format:H:i|after:heure_debut',
            'lieu' => 'required|string|max:255',
            'adresse' => 'nullable|string|max:255',
            'ville' => 'nullable|string|max:100',
            'code_postal' => 'nullable|string|max:10',
            'prix_mensuel' => 'required|numeric|min:0',
            'prix_essai' => 'nullable|numeric|min:0',
            'actif' => 'boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $cour->update($request->all());

        return redirect()->route('admin.cours')
            ->with('success', 'Cours mis à jour avec succès.');
    }

    public function destroy(Cours $cour)
    {
        $cour->delete();

        return redirect()->route('admin.cours')
            ->with('success', 'Cours supprimé avec succès.');
    }
}