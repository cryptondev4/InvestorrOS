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

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', 'HomeController@index')->name('home');
Route::resource('tasks', 'TaskController');
Route::resource('deals', 'DealController');
Route::post('deals/{deal}/stage', 'DealController@updateStage')->name('deals.updateStage');
Route::get('deals/{deal}/notes', 'NoteController@index')->name('deals.notes.index');
Route::post('deals/{deal}/notes', 'NoteController@store')->name('deals.notes.store');
Route::get('deals/{deal}/notes/export', 'NoteController@exportMemo')->name('deals.notes.export');
Route::get('companies', 'CompanyController@index')->name('companies.index');
Route::get('companies/export', 'CompanyController@exportCsv')->name('companies.export');

