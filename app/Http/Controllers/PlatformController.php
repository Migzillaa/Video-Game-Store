<?php

namespace App\Http\Controllers;

use App\Models\Platform;
use Illuminate\Http\Request;

class PlatformController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $platforms = Platform::paginate(10);
        return view('platforms.index', compact('platforms'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('platforms.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:platforms',
            'description' => 'nullable|string',
        ]);
        
        Platform::create($validated);
        
        return redirect()->route('admin.platforms.index')
            ->with('success', 'Platform created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Platform $platform)
    {
        return view('platforms.show', compact('platform'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Platform $platform)
    {
        return view('platforms.edit', compact('platform'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Platform $platform)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:platforms,name,' . $platform->id,
            'description' => 'nullable|string',
        ]);
        
        $platform->update($validated);
        
        return redirect()->route('admin.platforms.index')
            ->with('success', 'Platform updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Platform $platform)
    {
        // Check if platform has games before deleting
        if ($platform->games()->count() > 0) {
            return redirect()->route('admin.platforms.index')
                ->with('error', 'Cannot delete platform that has games. Delete the games first.');
        }
        
        $platform->delete();
        
        return redirect()->route('admin.platforms.index')
            ->with('success', 'Platform deleted successfully!');
    }
}