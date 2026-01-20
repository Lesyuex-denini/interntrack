<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InternController;


Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');

Route::get('/interns', [InternController::class, 'index'])->name('interns.index');
/*Route::get('/interns', function(){
    return "INTERNS ROUTE WORKS!";
});*/
Route::get('/interns/create', [InternController::class, 'create'])->name('interns.create');
Route::post('/interns', [InternController::class, 'store'])->name('interns.store');

Route::get('/interns/{intern}/edit', [InternController::class, 'edit'])->name('interns.edit');
Route::put('/interns/{intern}', [InternController::class, 'update'])->name('interns.update');
