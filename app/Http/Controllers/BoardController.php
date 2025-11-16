<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Board;
use App\Models\Workspace;
class BoardController extends Controller
{
   /**
     * Display all boards.
     */
    public function index()
    {
        $boards = Board::with('workspace')->latest()->get();
        return view('boards.index', compact('boards'));

    }

    /**
     * Show the create board form.
     */
    public function create()
    {
        $workspaces = Workspace::all();
        $viewTypes = ['table', 'kanban', 'calendar'];

        return view('boards.create', compact('workspaces', 'viewTypes'));
    }

    /**
     * Store a newly created board.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'workspace_id' => 'required|exists:workspaces,id',
            'view_type' => 'required|in:table,kanban,calendar',
        ]);

        Board::create($validated);

        return redirect()->route('boards.index')
                         ->with('success', 'Board created successfully!');
    }

    /**
     * Show the edit form for a specific board.
     */
    public function edit(Board $board)
    {
        $workspaces = Workspace::all();
        $viewTypes = ['table', 'kanban', 'calendar'];

        return view('boards.edit', compact('board', 'workspaces', 'viewTypes'));
    }

    /**
     * Update a specific board.
     */
    public function update(Request $request, Board $board)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'workspace_id' => 'required|exists:workspaces,id',
            'view_type' => 'required|in:table,kanban,calendar',
        ]);

        $board->update($validated);

        return redirect()->route('boards.index')
                         ->with('success', 'Board updated successfully!');
    }

    /**
     * Delete a specific board.
     */
    public function destroy(Board $board)
    {
        $board->delete();

        return redirect()->route('boards.index')
                         ->with('success', 'Board deleted successfully!');
    }

    /**
     * (Optional) Show a single board details page.
     */
    public function show(Board $board)
    {
        return view('boards.show', compact('board'));
    }
    public function showKanban($id)
{
    $board = Board::with(['folders.tasks'])->findOrFail($id);
    return view('boards.kanban', compact('board'));
}
}
