<?php

namespace App\Http\Controllers;

use App\Models\Platform;
use Illuminate\Http\Request;

class PlatformController extends Controller
{
    /**
     * Display a listing of platforms.
     */
    public function index()
    {
        $platforms = Platform::paginate(10);
        return view('admin.platforms.index', compact('platforms'));
    }

    /**
     * Show the form for creating a new platform.
     */
    public function create()
    {
        return view('admin.platforms.create');
    }

    /**
     * Store a newly created platform.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);
        
        Platform::create($request->all());
        
        return redirect()->route('admin.platforms.index')
            ->with('success', 'Platform created successfully.');
    }

    /**
     * Display the specified platform.
     */
    public function show(Platform $platform)
    {
        return view('admin.platforms.show', compact('platform'));
    }

    /**
     * Show the form for editing a platform.
     */
    public function edit(Platform $platform)
    {
        return view('admin.platforms.edit', compact('platform'));
    }

    /**
     * Update the specified platform.
     */
    public function update(Request $request, Platform $platform)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);
        
        $platform->update($request->all());
        
        return redirect()->route('admin.platforms.index')
            ->with('success', 'Platform updated successfully.');
    }

    /**
     * Remove the specified platform.
     */
    public function destroy(Platform $platform)
    {
        $platform->delete();
        
        return redirect()->route('admin.platforms.index')
            ->with('success', 'Platform deleted successfully.');
    }
}