<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/pdf-viewer-test', function () {
    return view('livewire.pdf-viewer-modal', ['pdfUrl' => 'https://pdftron.s3.amazonaws.com/downloads/pl/webviewer-demo.pdf']);
});
