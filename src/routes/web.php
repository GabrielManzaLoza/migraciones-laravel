<?php

use App\Models\Note;
use App\Models\Employee;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::view('/', 'landing.index')-> name('home');
//Route::view('/inicio', 'landing.index')->name('home');

Route::view('/about', 'landing.about')-> name('about');
Route::view('/servicios', 'landing.services')->name('servicios');
Route::view('/contacto', 'landing.contact')->name('contactoS');
Route::view('/mateoTittle', 'landing.mateoTitulo')->name('mateoTittle');
Route::view('/MateoImg', 'landing.mateoImagen')->name('MateoImg');

Route::get('/crear-nota', function () {
    $note = new Note();
    $note->title = 'Mi primer nota';
    $note->description = 'Descripción de la nota';
    $note->done = false;
    $note->save();
    return 'Nota creada';
});

Route::get('/eliminar-nota', function () {
    $note = Note::find(4);
    if ($note) {
        $note->delete();
        return 'Nota eliminada con éxito';
    }
    return 'No hay notas para eliminar';
});

Route::get('/nota-masiva', function () {
    return Note::create([
        'title' => 'Nota masiva',
        'description' => 'Creada con create()',
        'done' => true,
    ]);
});

Route::get('/crear-empleado', function () {
    Employee::create([
        'emp_id' => 1,
        'emp_firstname' => 'Laura',
        'emp_lastname' => 'García Pérez',
        'emp_birth_date' => '1990-05-14',
        'emp_hire_date' => '2020-09-01',
        'salary' => 1850.50,
    ]);
    return 'Empleado creado';
});

Route::get('/usuarios', [UserController::class, 'index'])->name('user.index');
//Route::get('/', [UserController::class, 'index'])->name('user.index');