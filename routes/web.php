<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use App\Http\Controllers\ExperimentController;

/*
|--------------------------------------------------------------------------
| HALAMAN UTAMA
|--------------------------------------------------------------------------
*/

Route::get('/', [ExperimentController::class, 'show'])
    ->name('home');


/*
|--------------------------------------------------------------------------
| INSTRUKSI EKSPERIMEN
|--------------------------------------------------------------------------
*/

Route::get('/experiment/instructions', [ExperimentController::class, 'instructions'])
    ->name('experiment.instructions');


/*
|--------------------------------------------------------------------------
| ALOKASI TREATMENT
|--------------------------------------------------------------------------
*/

Route::post('/experiment/assign', [ExperimentController::class, 'assign'])
    ->name('experiment.assign');


/*
|--------------------------------------------------------------------------
| STATUS KUOTA TREATMENT
|--------------------------------------------------------------------------
*/

Route::get('/experiment/allocation-status', [ExperimentController::class, 'allocationStatus'])
    ->name('experiment.allocation-status');


/*
|--------------------------------------------------------------------------
| PREVIEW TREATMENT UNTUK DEVELOPMENT
|--------------------------------------------------------------------------
*/

Route::get('/experiment/preview/{treatment}', function ($treatment) {

    // Preview hanya dapat diakses pada environment local
    abort_unless(app()->environment('local'), 404);

    // Normalisasi nama treatment
    $treatment = strtoupper($treatment);

    // Validasi treatment
    abort_unless(
        in_array($treatment, ['A1', 'A2', 'B1', 'B2'], true),
        404
    );

    // Menentukan file Blade
    $view = 'treatment.' . $treatment;

    // Memastikan file Blade tersedia
    abort_unless(View::exists($view), 404);

    // Menampilkan halaman treatment
    return view($view);

})->name('treatment.preview');

