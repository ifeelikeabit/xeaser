<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Main\ProfileController;
use App\Http\Controllers\Admin\ManageUserController;
use App\Http\Controllers\Admin\ManagePageController;
use App\Http\Controllers\Admin\ManageBlogController;
use App\Http\Controllers\listen;
use App\Http\Controllers\Main\BlogController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/admin', function () {
    return view('admin.index');
})->middleware(['auth', 'verified'])->name('admin.index');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


    //admin routes. as now admin role not work.
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');

    Route::get('/admin/users', [ManageUserController::class, 'index'])->name('admin.users.index');
    Route::get('/admin/blogs', [ManageBlogController::class, 'index'])->name('admin.blogs.index');
    Route::get('/admin/pages', [ManagePageController::class, 'index'])->name('admin.pages.index');


    //Manage blogs
    Route::get('/admin/blogs/create', [ManageBlogController::class, 'create'])->name('admin.blogs.create');
    Route::post('/admin/blogs/store', [ManageBlogController::class, 'store'])->name('admin.blogs.store');
    Route::post('/admin/blogs/show/{id}',  [ManageBlogController::class, 'show'])->name('admin.blogs.show');
    Route::get('/admin/blogs/show/{id}',  [ManageBlogController::class, 'show'])->name('admin.blogs.show');
    Route::get('/admin/blogs/edit', [ManageBlogController::class, 'edit'])->name('blog.edit');
    Route::post('/admin/blogs/update', [ManageBlogController::class, 'update'])->name('blog.update');


    //Manage users
    Route::get('/admin/users/create', [ManageUserController::class, 'create'])->name('admin.users.create');
    Route::post('/admin/users/store', [ManageUserController::class, 'store'])->name('admin.users.store');

    //Manage Pages
    Route::get('/admin/pages/', [ManagePageController::class, 'index'])->name('admin.pages.index');
    Route::get('/admin/pages/create', [ManagePageController::class, 'create'])->name('admin.pages.create');
    Route::post('/admin/pages/store', [ManagePageController::class, 'store'])->name('admin.pages.store');
    Route::post('/admin/pages/delete', [ManagePageController::class, 'delete'])->name('admin.pages.delete');
    Route::post('/admin/pages/edit', [ManagePageController::class, 'edit'])->name('admin.pages.edit');
    Route::post('/admin/pages/save', [ManagePageController::class, 'save'])->name('admin.pages.save');
    Route::post('/admin/pages/render/{slug}', [ManagePageController::class, 'render'])->name('admin.pages.render');

    //end of admin routes//

    //Users blog functions

    Route::get('/blog/dashboard', [BlogController::class, 'dashboard'])->name('blog.dashboard');
    Route::post('/blog/store', [BlogController::class, 'store'])->name('blog.store');
    Route::post('/blog/save', [BlogController::class, 'save'])->name('blog.save');
    Route::post('/blog/edit', [BlogController::class, 'edit'])->name('blog.edit');
    Route::get('/blog/create', [BlogController::class, 'create'])->name('blog.create');
    Route::delete('/blog/delete', [BlogController::class, 'delete'])->name('blog.delete');
   
});

Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/profile/{author}', [BlogController::class, 'profile'])->name('blog.profile');
Route::get('/blog/{author}', [BlogController::class, 'getAuthor'])->name('blog.author');
Route::get('/blog/{author}/{id}', [BlogController::class, 'get'])->name('blog.get');




//Page
Route::get('/live', function () {
    return view('liverender');
});
Route::get('/button', function () {
    return view('button');
});
Route::get('/savelisten', function () {
    return view('savelisten');
});

Route::post('/listen', [listen::class, 'listen'])->name('listen');

require __DIR__ . '/auth.php';
Route::get('/{slug}', [ManagePageController::class, 'render'])->name('admin.pages.render');
