<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePodcastRequest;
use App\Models\Podcast;
use Illuminate\Http\Request;

class PodcastController extends Controller
{
    // Liste tous les podcasts avec les informations de l'animateur
    public function index() {
        return Podcast::with('host')->get();
    }

    // Crée un nouveau podcast (utilise StorePodcastRequest pour validation)
    public function store(StorePodcastRequest $request) {
        $data = $request->validated();
        $data['host_id'] = auth()->id();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('podcasts', 'public');
        }

        $podcast = Podcast::create($data);
        return response()->json($podcast, 201);
    }

    // Affiche les détails d’un podcast avec épisodes et animateur
    public function show(Podcast $podcast) {
        return $podcast->load('episodes', 'host');
    }

    // Met à jour un podcast (seulement propriétaire ou admin)
    public function update(StorePodcastRequest $request, Podcast $podcast) {
        $this->authorize('update', $podcast);

        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('podcasts', 'public');
        }

        $podcast->update($data);
        return response()->json($podcast);
    }

    // Supprime un podcast (seulement propriétaire ou admin)
    public function destroy(Podcast $podcast) {
        $this->authorize('delete', $podcast);
        $podcast->delete();

        return response()->json(['message' => 'Podcast deleted']);
    }
}
