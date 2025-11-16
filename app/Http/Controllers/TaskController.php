<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\Board;
use App\Models\Folder;
use App\Models\User;
use App\Models\Attachment;
use App\Models\Notification; // Don't forget to import Notification
use Barryvdh\DomPDF\Facade\Pdf;
class TaskController extends Controller
{
    // List all tasks
    public function index()
    {
        // Show tasks latest first (recent on top)
        $tasks = Task::with('board', 'folder', 'creator', 'attachments')->latest()->get();
        return view('tasks.index', compact('tasks'));
    }

    // Show create form
    public function create()
    {
        $boards = Board::all();
        $folders = Folder::all();
        $users = User::all(); // For created_by
        $statuses = ['pending', 'in_progress', 'completed'];

        return view('tasks.create', compact('boards', 'folders', 'users', 'statuses'));
    }

    // Store task
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
            'status' => 'required|in:pending,in_progress,completed',
            'board_id' => 'required|exists:boards,id',
            'folder_id' => 'required|exists:folders,id',
            'created_by' => 'required|exists:users,id',
        ]);

        $task = Task::create($validated);

        // Create notification
        Notification::create([
            'user_id' => auth()->id(),
            'message' => "A new task '{$task->title}' has been created.",
        ]);

        return redirect()->route('tasks.index')->with('success', 'Task created successfully!');
    }

    // Show edit form
    public function edit(Task $task)
    {
        $boards = Board::all();
        $folders = Folder::all();
        $users = User::all();
        $statuses = ['pending', 'in_progress', 'completed'];

        return view('tasks.edit', compact('task', 'boards', 'folders', 'users', 'statuses'));
    }

    // Update task
    public function update(Request $request, Task $task)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
            'status' => 'required|in:pending,in_progress,completed',
            'board_id' => 'required|exists:boards,id',
            'folder_id' => 'required|exists:folders,id',
            'created_by' => 'required|exists:users,id',
        ]);

        $task->update($validated);

        // Create notification
        Notification::create([
            'user_id' => auth()->id(),
            'message' => "Task '{$task->title}' has been updated.",
        ]);

        return redirect()->route('tasks.index')->with('success', 'Task updated successfully!');
    }

    // Delete task
    public function destroy(Task $task)
    {
        $taskTitle = $task->title; // store before delete
        $task->delete();

        // Create notification
        Notification::create([
            'user_id' => auth()->id(),
            'message' => "Task '{$taskTitle}' was deleted.",
        ]);

        return redirect()->route('tasks.index')->with('success', 'Task deleted successfully!');
    }

    // Move task to another folder (for Kanban)
    public function move(Request $request, Task $task)
    {
        $request->validate([
            'folder_id' => 'required|exists:folders,id',
            'position' => 'nullable|integer'
        ]);

        $task->folder_id = $request->folder_id;
        // Optional: if you want to handle ordering
        // $task->position = $request->position;
        $task->save();

        return response()->json(['success' => true]);
    }
public function exportPdf()
{
    $tasks = Task::with(['board', 'folder', 'creator', 'attachments'])->get();

    $pdf = Pdf::loadView('tasks.pdf', compact('tasks'));

    return $pdf->download('tasks_report.pdf');
}
}
