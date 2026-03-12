<?php
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;


Route::get('/', [UserController::class,'index'])->name('user.name'); //index.blade
Route::get('/show-user/{user}',[UserController::class,'show'])->name('user.show'); // Visualizar chamado
Route::get('/create-user',[UserController::class,'create'])->name('user.create'); //create.blade
Route::post('/store-user', [UserController::class,'store'])->name('user-store');
Route::get('/edit-user/{user}',[UserController::class,'edit'])->name('user.edit'); //editar o formulário
Route::put('/update-user/{user}', [UserController::class, 'update'])->name('user.update');
Route::delete('/destroy-user/{user}',[UserController::class,'destroy'])->name('user.destroy'); //Excluir





