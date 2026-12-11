<?php

namespace App\Http\Controllers;

use App\Http\Requests\ApiKeyRequest;
use App\Models\ApiKey;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class ApiKeyController extends Controller
{
    public function index(Request $request): Response
    {
        $apiKeys = $request->user()
            ->apiKeys()
            ->latest()
            ->get();

        return Inertia::render('ApiKeys/Index', [
            'apiKeys' => $apiKeys,
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('ApiKeys/Create');
    }

    public function store(ApiKeyRequest $request): RedirectResponse
    {
        $plainKey = 'kool_'.Str::random(40);

        $request->user()->apiKeys()->create([
            'uuid' => 'key-'.Str::uuid(),
            'name' => $request->validated('name'),
            'key' => hash('sha256', $plainKey),
        ]);

        return redirect()->route('api-keys.index')
            ->with('newApiKey', $plainKey)
            ->with('flash', ['banner' => 'Clé API créée.']);
    }

    public function edit(Request $request, ApiKey $apiKey): Response
    {
        abort_if($apiKey->user_id !== $request->user()->id, 403);

        return Inertia::render('ApiKeys/Edit', [
            'apiKey' => $apiKey,
        ]);
    }

    public function update(ApiKeyRequest $request, ApiKey $apiKey): RedirectResponse
    {
        abort_if($apiKey->user_id !== $request->user()->id, 403);

        $apiKey->update([
            'name' => $request->validated('name'),
        ]);

        return redirect()->route('api-keys.index')
            ->with('flash', ['banner' => 'Clé API modifiée.']);
    }

    public function destroy(Request $request, ApiKey $apiKey): RedirectResponse
    {
        abort_if($apiKey->user_id !== $request->user()->id, 403);

        $apiKey->delete();

        return redirect()->route('api-keys.index')
            ->with('flash', ['banner' => 'Clé API supprimée.']);
    }
}
