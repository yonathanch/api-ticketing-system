<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TicketController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

Route::middleware('auth:sanctum')->group(function(){
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    
    //getall-ticket
    Route::get('/ticket', [TicketController::class, 'index']);
    //create-ticket
    Route::post('/ticket', [TicketController::class, 'store']);

    //detailticket
    Route::get('/ticket/{code}', [TicketController::class, 'show']);
    //createReply
    Route::post('/ticket-reply/{code}', [TicketController::class, 'storeReply']);

    Route::get('/dashboard/statistics', [DashboardController::class, 'getStatistics']);

});