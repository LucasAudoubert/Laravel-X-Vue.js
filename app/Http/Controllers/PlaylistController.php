<?php

namespace App\Http\Controllers;

use App\Http\Requests\PlaylistRequest;
use App\Models\Playlist;
use App\Models\Track;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;

class PlaylistController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = request()->user();
        $playlists = $user->playlists;

        return Inertia::render('Playlists/Index', [
            'playlists' => $playlists,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $tracks = Track::where('display', true)->get();

        return Inertia::render('Playlists/Create', [
            'tracks' => $tracks,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PlaylistRequest $request)
    {
        $tracks = Track::whereIn('uuid', $request->tracks)->where('display', true)->get();

        if ($tracks->count() !== count($request->tracks)) {
            throw ValidationException::withMessages([
                'tracks' => ['Musique invalide.'],
            ]);
        }

        $playlist = Playlist::create([
            'uuid' => 'ply-'.Str::uuid(),
            'user_id' => $request->user()->id,
            'title' => $request->title,
        ]);

        $playlist->tracks()->attach($tracks->pluck('id'));

        return redirect()->route('playlists.index')
            ->with('flash', ['banner' => 'Playlist créée.']);
    }

    /**
     * Display the specified resource.
     */
    public function show(Playlist $playlist)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Playlist $playlist)
    {
        abort_if($playlist->user_id !== request()->user()->id, 403);

        $tracks = Track::where('display', true)->get();

        return Inertia::render('Playlists/Edit', [
            'playlist' => $playlist->load('tracks'),
            'tracks' => $tracks,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PlaylistRequest $request, Playlist $playlist)
    {
        abort_if($playlist->user_id !== $request->user()->id, 403);

        $tracks = Track::whereIn('uuid', $request->tracks)->where('display', true)->get();

        if ($tracks->count() !== count($request->tracks)) {
            throw ValidationException::withMessages([
                'tracks' => ['Musique invalide.'],
            ]);
        }

        $playlist->title = $request->title;
        $playlist->save();

        $playlist->tracks()->sync($tracks->pluck('id'));

        return redirect()->route('playlists.index')
            ->with('flash', ['banner' => 'Playlist modifiée.']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Playlist $playlist)
    {
        abort_if($playlist->user_id !== request()->user()->id, 403);

        $playlist->tracks()->detach();
        $playlist->delete();

        return redirect()->route('playlists.index')
            ->with('flash', ['banner' => 'Playlist supprimée.']);
    }
}
