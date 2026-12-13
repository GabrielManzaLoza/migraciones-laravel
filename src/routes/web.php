<?php

use App\Models\Note;

Route::view('/', 'landing.index')-> name('home');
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