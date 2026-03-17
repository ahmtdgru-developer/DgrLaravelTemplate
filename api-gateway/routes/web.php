<?php

use App\Presentation\Http\Controllers\Docs\SwaggerUiController;
use Illuminate\Support\Facades\Route;

Route::get('/docs', SwaggerUiController::class);
