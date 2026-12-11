<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\ApiKey;
use Illuminate\Support\Str;

class ApiKeyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = request()->user();
        $apiKeys = $user->apiKeys;

        return Inertia::render('ApiKeys/Index', [
            'apiKeys' => $apiKeys,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        ApiKey::create([
            'uuid' => Str::uuid(),
            'user_id' => $request->user()->id,
            'name' => $request->name,
            'key' => Str::random(40),
        ]);

        return redirect()->route('api-keys.index');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ApiKey $apiKey)
    {
        abort_if($apiKey->user_id !== $request->user()->id, 403);

        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $apiKey->update([
            'name' => $request->name,
        ]);

        return redirect()->route('api-keys.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, ApiKey $apiKey)
    {
        abort_if($apiKey->user_id !== $request->user()->id, 403);

        $apiKey->delete();

        return redirect()->route('api-keys.index');
    }
}
