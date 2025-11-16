<?php

namespace App\Http\Controllers;

use App\Models\Folder;
use App\Models\Board;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Import Auth facade

class FolderController extends Controller
{
    // List all folders
    public function index()
    {
        $folders = Folder::with('board', 'parent')->latest()->get();
        return view('folders.index', compact('folders'));
    }

    // Show create form
    public function create()
    {
        $boards = Board::all();
        $folders = Folder::all(); // For selecting parent folder
        return view('folders.create', compact('boards', 'folders'));
    }

    // Store folder
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'board_id' => 'required|exists:boards,id',
            'parent_id' => 'nullable|exists:folders,id',
        ]);

        // Add created_by automatically
        $validated['created_by'] = Auth::id();

        Folder::create($validated);

        return redirect()->route('folders.index')->with('success', 'Folder created successfully!');
    }

    // Show edit form
    public function edit(Folder $folder)
    {
        $boards = Board::all();
        $folders = Folder::where('id', '!=', $folder->id)->get(); // Avoid self as parent
        return view('folders.edit', compact('folder', 'boards', 'folders'));
    }

    // Update folder
    public function update(Request $request, Folder $folder)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'board_id' => 'required|exists:boards,id',
            'parent_id' => 'nullable|exists:folders,id',
        ]);

        // Optionally, you can track who updated
        // $validated['updated_by'] = Auth::id();

        $folder->update($validated);

        return redirect()->route('folders.index')->with('success', 'Folder updated successfully!');
    }

    // Delete folder
    public function destroy(Folder $folder)
    {
        $folder->delete();
        return redirect()->route('folders.index')->with('success', 'Folder deleted successfully!');
    }
}
