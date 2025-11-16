<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Workspace;
use App\Models\User;

class WorkspaceController extends Controller
{
     // List all workspaces
    public function index()
    {
        $workspaces = Workspace::with('owner')->get();
        return view('workspaces.index', compact('workspaces'));
    }

    // Show create form
    public function create()
    {
        $users = User::all();
        return view('workspaces.create', compact('users'));
    }

    // Store workspace
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'owner_id' => 'required|exists:users,id',
        ]);

        Workspace::create($request->all());

        return redirect()->route('workspaces.index')->with('success', 'Workspace created successfully!');
    }

    // Show edit form
    public function edit(Workspace $workspace)
    {
        $users = User::all();
        return view('workspaces.edit', compact('workspace', 'users'));
    }

    // Update workspace
    public function update(Request $request, Workspace $workspace)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'owner_id' => 'required|exists:users,id',
        ]);

        $workspace->update($request->all());

        return redirect()->route('workspaces.index')->with('success', 'Workspace updated successfully!');
    }

    // Delete workspace
    public function destroy(Workspace $workspace)
    {
        $workspace->delete();
        return redirect()->route('workspaces.index')->with('success', 'Workspace deleted successfully!');
    }
}
