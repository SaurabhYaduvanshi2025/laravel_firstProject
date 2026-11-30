use App\Http\Controllers\RegistrationController;

Route::controller(RegistrationController::class)->prefix('registrations')->name('registrations.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/create', 'create')->name('create');
    Route::post('/', 'store')->name('store');
    Route::get('/{registration}/edit', 'edit')->name('edit');
    Route::put('/{registration}', 'update')->name('update');
    Route::delete('/{registration}', 'destroy')->name('destroy');
});