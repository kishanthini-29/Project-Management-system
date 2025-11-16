<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attachment;
use App\Models\Task;
use Illuminate\Support\Facades\Storage;

class AttachmentController extends Controller
{
    // Upload a new attachment for a task
    public function store(Request $request, Task $task)
    {
        $request->validate([
            'file' => 'required|file|max:10240', // max 10MB
        ]);

        $file = $request->file('file');
        $path = $file->store('attachments', 'public'); // storage/app/public/attachments

        Attachment::create([
            'task_id' => $task->id,
            'file_path' => $path,
            'type' => $file->getClientOriginalExtension(),
        ]);

        return redirect()->back()->with('success', 'File uploaded successfully!');
    }

    // Delete an attachment
    public function destroy(Attachment $attachment)
    {
        if (Storage::disk('public')->exists($attachment->file_path)) {
            Storage::disk('public')->delete($attachment->file_path);
        }

        $attachment->delete();

        return redirect()->back()->with('success', 'Attachment deleted successfully!');
    }
}
