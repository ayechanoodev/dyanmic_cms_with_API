<?php

use App\Models\Enquiry;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
//
Route::get('/', fn () => redirect()->route('filament.admin.pages.dashboard'));

Route::get('/test', function (): void {
    $data = Enquiry::with(['interest', 'required', 'mainCategory', 'position'])->get();
    dd($data->toArray());
});
