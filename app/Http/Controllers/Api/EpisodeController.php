<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class EpisodeController extends Controller
{
    public function store(Request $request, Podcast $podcast){
    $this->authorize('update', $podcast);

    $data = $request->validate([
        'title'=>'required|string',
        'description'=>'required|string',
        'audio_file'=>'required|file|mimes:mp3,wav'
    ]);

    $data['audio_file'] = $request->file('audio_file')->store('episodes','public');
    $data['podcast_id'] = $podcast->id;

    $episode = Episode::create($data);
    return response()->json($episode,201);
}

}
