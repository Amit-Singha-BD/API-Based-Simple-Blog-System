<?php
use App\Http\Controllers\Auth\AuthenticationController;
use App\Http\Controllers\Backend\CategoryController;
use App\Http\Controllers\Backend\ContactController;
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Backend\PostController;
use App\Http\Controllers\Backend\SettingController;
use App\Http\Controllers\Backend\UserController;
use App\Http\Controllers\Frontend\FrontendController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FrontendController::class, 'homeView'])->name('home.view');
Route::get('post/view/{id}', [FrontendController::class, 'postView'])->name('post.view');
Route::get('about/view', [FrontendController::class, 'aboutView'])->name('about.view');
Route::get('contact/view', [FrontendController::class, 'contactView'])->name('contact.view');
Route::post('contact/submit', [FrontendController::class, 'contactSubmit'])->name('contact.submit');


Route::get('login/view', [AuthenticationController::class, 'loginView'])->name('login.view');
Route::post('login/submit', [AuthenticationController::class, 'loginSubmit'])->name('login.submit');
Route::post('logout', [AuthenticationController::class, 'logout'])->name('logout');

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('posts', PostController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('users', UserController::class);

    Route::get('contacts/unread', [ContactController::class, 'unread'])->middleware('admin')->name('contacts.unread');
    Route::get('contacts/read', [ContactController::class, 'read'])->middleware('admin')->name('contacts.read');
    Route::get('contacts/{contact}', [ContactController::class, 'show'])->middleware('admin')->name('contacts.show');
    Route::patch('message/read/{contact}', [ContactController::class, 'messageRead'])->middleware('admin')->name('message.read');

    Route::get('settings', [SettingController::class, 'index'])->middleware('admin')->name('settings.index');
    Route::post('settings', [SettingController::class, 'update'])->middleware('admin')->name('settings.update');
});