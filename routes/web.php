<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () { return view('pages.inicio'); });
Route::get('/inicio', function () { return view('pages.inicio'); });
Route::get('/directorio', function () { return view('pages.directorio'); });
Route::get('/guia-paciente', function () { return view('pages.guia-paciente'); });
Route::get('/horarios', function () { return view('pages.guia-paciente'); });
Route::get('/citas', function () { return view('pages.citas'); });
Route::get('/servicios', function () { return view('pages.servicios'); });
Route::get('/noticias', function () { return view('pages.noticias'); });
Route::get('/preguntas', function () { return view('pages.preguntas'); });
Route::get('/directorio-medico', function () { return view('pages.directorio-medico'); });
Route::get('/nosotros', function () { return view('pages.nosotros'); });
Route::get('/contacto', function () { return view('pages.contacto'); });
