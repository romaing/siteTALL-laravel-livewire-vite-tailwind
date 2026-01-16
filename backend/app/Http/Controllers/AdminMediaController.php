<?php

namespace App\Http\Controllers;

use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class AdminMediaController extends Controller
{
    public function index(Request $request)
    {
        $query = Media::query();

        // Filtrer par collection si spécifiée
        if ($request->has('collection') && !empty($request->collection)) {
            $query->where('collection', $request->collection);
        }

        $media = $query->latest()->paginate(20);
        $collections = Media::distinct('collection')->pluck('collection')->filter();

        return view('admin.media.index', compact('media', 'collections'));
    }

    public function create()
    {
        return view('admin.media.create');
    }

    public function store(Request $request)
    {
        // Upload depuis fichiers locaux
        if ($request->hasFile('files')) {
            $request->validate([
                'files.*' => 'required|file|mimes:jpeg,png,jpg,gif,svg|max:2048',
                'collection' => 'nullable|string|max:255'
            ]);

            $uploadedFiles = [];

            foreach ($request->file('files') as $file) {
                $originalName = $file->getClientOriginalName();
                $fileName = time() . '_' . $originalName;
                $path = $file->storeAs('media', $fileName, 'public');

                $media = Media::create([
                    'name' => pathinfo($originalName, PATHINFO_FILENAME),
                    'file_name' => $fileName,
                    'mime_type' => $file->getMimeType(),
                    'path' => $path,
                    'disk' => 'public',
                    'file_size' => $file->getSize(),
                    'collection' => $request->collection ?: 'general',
                ]);

                $uploadedFiles[] = $media;
            }

            return redirect()->route('admin.media')
                ->with('success', count($uploadedFiles) . ' fichier(s) uploadé(s) avec succès.');
        }

        // Upload depuis URL
        if ($request->has('image_url')) {
            $request->validate([
                'image_url' => 'required|url',
                'name' => 'required|string|max:255',
                'collection' => 'nullable|string|max:255'
            ]);

            try {
                // Télécharger l'image depuis l'URL
                $imageContent = file_get_contents($request->image_url);

                if ($imageContent === false) {
                    return redirect()->back()
                        ->withErrors(['image_url' => 'Impossible de télécharger l\'image depuis cette URL.'])
                        ->withInput();
                }

                // Déterminer l'extension du fichier
                $imageInfo = getimagesizefromstring($imageContent);
                if (!$imageInfo) {
                    return redirect()->back()
                        ->withErrors(['image_url' => 'L\'URL ne pointe pas vers une image valide.'])
                        ->withInput();
                }

                $mimeType = $imageInfo['mime'];
                $extension = explode('/', $mimeType)[1];

                // Créer un nom de fichier unique
                $fileName = time() . '_' . preg_replace('/[^a-zA-Z0-9]/', '_', $request->name) . '.' . $extension;
                $path = 'media/' . $fileName;

                // Sauvegarder l'image
                Storage::disk('public')->put($path, $imageContent);

                // Créer l'entrée en base de données
                $media = Media::create([
                    'name' => $request->name,
                    'file_name' => $fileName,
                    'mime_type' => $mimeType,
                    'path' => $path,
                    'disk' => 'public',
                    'file_size' => strlen($imageContent),
                    'collection' => $request->collection ?: 'general',
                ]);

                return redirect()->route('admin.media')
                    ->with('success', 'Image téléchargée depuis Internet avec succès.');

            } catch (\Exception $e) {
                return redirect()->back()
                    ->withErrors(['image_url' => 'Erreur lors du téléchargement de l\'image : ' . $e->getMessage()])
                    ->withInput();
            }
        }

        return redirect()->back()
            ->withErrors(['general' => 'Aucun fichier ou URL fourni.']);
    }

    public function show($id)
    {
        $media = Media::findOrFail($id);
        return view('admin.media.show', compact('media'));
    }

    public function edit($id)
    {
        $media = Media::findOrFail($id);
        return view('admin.media.edit', compact('media'));
    }

    public function update(Request $request, $id)
    {
        $media = Media::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'collection' => 'nullable|string|max:255'
        ]);

        $media->update($request->only(['name', 'collection']));

        return redirect()->route('admin.media')
            ->with('success', 'Média mis à jour avec succès.');
    }

    public function destroy($id)
    {
        $media = Media::findOrFail($id);

        // Delete file from storage
        $media->deleteFile();

        // Delete from database
        $media->delete();

        return redirect()->route('admin.media')
            ->with('success', 'Média supprimé avec succès.');
    }
}
