<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/api-get', function () {
    $response = Http::get('https://jsonplaceholder.typicode.com/users/1');

    return $response->json();
});

Route::get('/api-post', function () {
    $response = Http::post('https://jsonplaceholder.typicode.com/posts', [
        'title'  => 'Saurabh Laravel Practice',
        'body'   => 'HTTP Client se data send ho raha hai',
        'userId' => 1,
    ]);

    return [
        'status' => $response->status(),
        'reply'  => $response->json(),
    ];
});

Route::get('/all-leads', function () {
    return DB::table('leads')->get();
});
