<?php

use App\Http\Controllers\DocumentController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DocumentController::class, 'create'])->name('home');

Route::get('/documents', [DocumentController::class, 'index'])->name('documents.index');

Route::post('/documents', [DocumentController::class, 'store'])->name('documents.store');

Route::get('/documents/{document}/pdf', [DocumentController::class, 'exportPdf'])
    ->name('documents.export.pdf');

Route::post('/document/pdf', [DocumentController::class, 'pdf'])
    ->name('document.pdf');

Route::post('/document/pdf-base64', [DocumentController::class, 'pdfBase64'])
    ->name('document.pdf.base64');
