<?php

use App\Http\Controllers\ArticoloController;
use App\Http\Controllers\GruppoController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

Route::get('/', function () {
    return view('articolo.index');
});

Route::get('/db-test', function () {
    try {
        $results = DB::table('tabella_prova')->get();
        return response()->json($results);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()]);
    }
});

// ARTICOLO
Route::resource('articoli', ArticoloController::class);
Route::resource('gruppi', GruppoController::class);
