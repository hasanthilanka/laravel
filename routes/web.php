<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NoteController;
use Illuminate\Support\Facades\Mail;
use App\Mail\TestMail;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
    
});
Route::resource('notes', NoteController::class);
//Route::get('/details', 'App\Http\Controllers\StudentController@display');
//Route::resource('notes','App\Http\Controllers\NoteController::index');
Route::get('/upload-image', [NoteController::class, 'createimage'])->name('notes.createimage');
Route::post('/upload-image', [NoteController::class, 'storeimage'])->name('notes.storeimage');

Route::get('/send-email', function () {
    $data = [
        'title' => 'Welcome to Laravel Mail!',
        'body' => 'This is a test email from Laravel.'
    ];

    Mail::to('indikag84@gmail.com')->send(new TestMail($data));

    return "Email has been sent.";
});