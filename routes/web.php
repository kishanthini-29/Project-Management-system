<?php

//define particular controllers
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\BoardController;
use App\Http\Controllers\WorkspaceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FolderController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\AttachmentController;
use App\Http\Controllers\NotificationController;


//guest routes- public routes (login, forgot password)
Route::middleware('guest')->group(function () {

    //login routes
    Route::get('/', [LoginController::class, 'showLoginForm'])->name('login'); // welcome page
    Route::get('/login', [LoginController::class, 'showLoginForm']); // show login from
    Route::post('/login', [LoginController::class, 'login'])->name('login.post'); // login form post function Route

    // Forgot password
    Route::get('/forgot-password', [LoginController::class, 'showForgotForm'])->name('password.request');
    Route::post('/forgot-password', [LoginController::class, 'sendDemoPassword'])->name('password.email'); // get demo password through the email

});



//Authentication Routes - if logged Show these routes
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.admin_dashboard');

    // users route- register route
    Route::get('/admin_users', [UsersController::class, 'admin_users'])->name('admin.admin_users'); // show users
    Route::get('/register', [LoginController::class, 'showRegisterForm'])->name('register'); // show register form
    Route::post('/register', [LoginController::class, 'register'])->name('register.post'); // Register form Post Function
    Route::delete('/users/{user}', [UsersController::class, 'destroy'])->name('users.destroy');
    // Admin Profile
    Route::get('/profile', [ProfileController::class, 'admin_profile'])->name('admin.admin_profile'); // show profile
    Route::put('/user/password/update', [UsersController::class, 'updatePassword'])->name('user.password.update'); //user password update

    // Notifications
    Route::get('notifications', [NotificationController::class, 'index'])->name('notifications.index'); // show notifications  page
    Route::put('notifications/{notification}/read', [NotificationController::class, 'markRead'])->name('notifications.markRead'); // mark as read function

    //workspaces routes
    Route::get('/workspaces', [WorkspaceController::class, 'index'])->name('workspaces.index');
    Route::get('/workspace-create', [WorkspaceController::class, 'create'])->name('workspaces.create');
    Route::post('/workspace-store', [WorkspaceController::class, 'store'])->name('workspaces.store');
    Route::get('/workspace-edit/{workspace}', [WorkspaceController::class, 'edit'])->name('workspaces.edit');
    Route::put('/workspace-update/{workspace}', [WorkspaceController::class, 'update'])->name('workspaces.update');
    Route::delete('/workspace-delete/{workspace}', [WorkspaceController::class, 'destroy'])->name('workspaces.destroy');

    // bords routes
    Route::get('/boards', [BoardController::class, 'index'])->name('boards.index');
    Route::get('/board-create', [BoardController::class, 'create'])->name('boards.create');
    Route::post('/board-store', [BoardController::class, 'store'])->name('boards.store');
    Route::get('/board-edit/{board}', [BoardController::class, 'edit'])->name('boards.edit');
    Route::put('/board-update/{board}', [BoardController::class, 'update'])->name('boards.update');
    Route::delete('/board-delete/{board}', [BoardController::class, 'destroy'])->name('boards.destroy');
    Route::get('/board-show/{board}', [BoardController::class, 'show'])->name('boards.show');

    //Folders routes
    Route::get('/folders', [FolderController::class, 'index'])->name('folders.index');
    Route::get('/folder-create', [FolderController::class, 'create'])->name('folders.create');
    Route::post('/folder-store', [FolderController::class, 'store'])->name('folders.store');
    Route::get('/folder-edit/{folder}', [FolderController::class, 'edit'])->name('folders.edit');
    Route::put('/folder-update/{folder}', [FolderController::class, 'update'])->name('folders.update');
    Route::delete('/folder-delete/{folder}', [FolderController::class, 'destroy'])->name('folders.destroy');

    //tasks routes
    Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');
    Route::get('/task-create', [TaskController::class, 'create'])->name('tasks.create');
    Route::post('/task-store', [TaskController::class, 'store'])->name('tasks.store');
    Route::get('/task-edit/{task}', [TaskController::class, 'edit'])->name('tasks.edit');
    Route::put('/task-update/{task}', [TaskController::class, 'update'])->name('tasks.update');
    Route::delete('/task-delete/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');
    Route::post('/task-move/{task}', [TaskController::class, 'move'])->name('tasks.move');
    //export to pdf
  Route::get('/tasks/export-pdf', [TaskController::class, 'exportPdf'])->name('tasks.exportPdf');

    //  comments , attachments route
    Route::prefix('admin')->group(function () {
        // Comments
        Route::post('tasks/{task}/comments', [CommentController::class, 'store'])->name('comments.store');
        Route::delete('comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');

        // Attachments
        Route::post('tasks/{task}/attachments', [AttachmentController::class, 'store'])->name('attachments.store');
        Route::delete('attachments/{attachment}', [AttachmentController::class, 'destroy'])->name('attachments.destroy');
    });

    // Logout route- final route
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

});
