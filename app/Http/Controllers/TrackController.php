<?php

namespace App\Http\Controllers;

use App\Models\Track;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class TrackController extends Controller
{
    public function index()
    {
        $tracks = Track::where('display', true)->orderBy('created_at', 'DESC')->get();

        return Inertia::render('Tracks/Index', [
            'tracks' => $tracks,
        ]);
    }

    public function create()
    {
        return Inertia::render('Tracks/Create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'artist' => ['required', 'string', 'min:2', 'max:255'],
            'music' => ['required', 'file', 'mimes:mp3,wav', 'max:10240'],
            'image' => ['nullable', 'image', 'max:2048'],
            'display' => ['nullable', 'boolean'],
        ]);

        $uuid = 'trk-'.Str::uuid();
        $musicExtension = $request->file('music')->extension();
        $musicPath = $request->file('music')->storeAs('tracks/musics', $uuid.'.'.$musicExtension);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imageExtension = $request->file('image')->extension();
            $imagePath = $request->file('image')->storeAs('tracks/images', $uuid.'.'.$imageExtension);
        }

        Track::create([
            'uuid' => $uuid,
            'title' => $request->title,
            'artist' => $request->artist,
            'music' => $musicPath,
            'image' => $imagePath,
            'display' => $request->boolean('display', true),
        ]);

        return redirect()->route('tracks.index')
            ->with('flash', ['banner' => 'Musique ajoutée.']);
    }

    public function edit(Track $track)
    {
        return Inertia::render('Tracks/Edit', [
            'track' => $track,
        ]);
    }

    public function update(Request $request, Track $track)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'artist' => ['required', 'string', 'min:2', 'max:255'],
            'display' => ['sometimes', 'boolean'],
        ]);

        $track->update($validated);

        return redirect()->route('tracks.index')
            ->with('flash', ['banner' => 'Musique modifiée.']);
    }

    public function destroy(Track $track)
    {
        $track->delete(); // $track = model instance

        return redirect()->route('tracks.index')
            ->with('flash', ['banner' => 'Musique supprimée.']);
    }
}
