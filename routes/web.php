<?php

use Illuminate\Support\Facades\Route;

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



Auth::routes();

Route::get('/home', 'HomeController@index')->name('home');
Route::get('/', 'HomeController@index')->name('home');

Route::resource('books', 'BooksController',[
	'except' => 'show'
]);
Route::resource('users', 'UsersController',[
	'except' => 'show'
]);
Route::resource('peminjamans', 'PeminjamansController',[
	'except' => 'show'
]);

Route::patch('status_peminjaman/{peminjaman}', 'PeminjamansController@status');

