<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TicketApiController;

Route::get('/tickets/pending', [TicketApiController::class, 'getPendingTickets']);
Route::post('/tickets/{id}/notify-status', [TicketApiController::class, 'notifyStatus']);
Route::get('/tickets/process', [TicketApiController::class, 'getProcessTickets']);