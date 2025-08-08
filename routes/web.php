<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;

Route::get('/', function () {
    return view('index');
});

// お問い合わせ画面
Route::get('/contact', [ContactController::class, 'showForm'])->name('contact.form');

// 確認画面
Route::post('/contact/confirm', [ContactController::class, 'confirm'])->name('contact.confirm');

// 送信処理 & 完了画面
Route::post('/contact/send', [ContactController::class, 'send'])->name('contact.send');

// 編集画面表示
Route::get('/contact/edit/{id}', [ContactController::class, 'edit'])->name('contact.edit');


// 編集完了画面
Route::get('/contact/complete', function () {
    return view('complete');
})->name('complete');

// 編集画面更新用のPUTルートを追加
Route::put('/contact/update/{id}', [ContactController::class, 'update'])->name('contact.update');


// 削除処理
Route::delete('/contact/{id}', [ContactController::class, 'destroy'])->name('contact.destroy');
