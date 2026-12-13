<?php
use Illuminate\Http\Request;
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

use App\Http\Controllers\LeadController;

Route::get('/leads', [LeadController::class, 'index'])->name('leads.index');
Route::post('/leads', [LeadController::class, 'store'])->name('leads.store');
Route::put('/leads/{id}', [LeadController::class, 'update'])->name('leads.update');
Route::delete('/leads/{id}', [LeadController::class, 'destroy'])->name('leads.destroy');


Route::get('/route-practice', function () {
    return view('route-practice');
});


Route::match(['get', 'post'], '/test-match', function (Request $request) {
    return "MATCH Route chala! Request Method tha: " . $request->method();
})->name('test.match');


Route::any('/test-any', function (Request $request) {
    return "ANY Route chala! Request Method tha: " . $request->method();
})->name('test.any');
