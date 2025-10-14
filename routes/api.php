<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\WisataController;

// API sederhana
Route::get('/lokasi', function (Request $req) {
    return response()->json([
        ["id"=>1,"nama"=>"Gedung A1","lat"=>-8.65,"lng"=>115.22],
        ["id"=>2,"nama"=>"Perpustakaan","lat"=>-8.64,"lng"=>115.23],
    ]);
});

Route::get('/wisata', [WisataController::class, 'index']);
Route::get('/wisata/{id}', [WisataController::class, 'show']);