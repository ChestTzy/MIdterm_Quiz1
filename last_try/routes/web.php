<?php
 
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReviewController; // Make sure this is here
 

 
Route::redirect('/', '/reviews/create'); // <-- YOUR NEW DEFAULT ROUTE
 
Route::resource('reviews', ReviewController::class);