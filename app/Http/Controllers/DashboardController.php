<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Board;

class DashboardController extends Controller
{
   public function index()
    {
        // For now, show the first board’s kanban view
        $board = Board::with(['folders.tasks'])->first();

        return view('admin.admin_dashboard', compact('board'));
    }
}
