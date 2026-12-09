<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\TagController;


// 認証なし
Route::get('/', [ContactController::class, 'index']);   //お問い合わせ入力ページ
Route::post('/contacts/confirm', [ContactController::class, 'confirm']); //お問い合わせ確認ページ
Route::post('/contacts', [ContactController::class, 'store']); //お問い合わせ確認ページ
Route::get('/thanks', [ContactController::class, 'thanks']);    //お問い合わせ送信完了後のサンクスページ


// 認証あり
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index']);    //管理画面

    Route::get('/admin/search', [AdminController::class, 'search']);

    Route::get('/admin/contacts/{contact}', [AdminController::class, 'show']);    //お問い合わせ詳細ページ
    Route::get('/admin/tags/{tag}/edit', [TagController::class, 'edit']);   //タグ編集ページ
    Route::delete('/admin/contacts/{contact}', [AdminController::class, 'delete']);   //指定したお問い合わせを削除
    // Route::get('/admin/tags', [TagController::class, 'index']);
    Route::post('/admin/tags', [TagController::class, 'store']);
    Route::delete('/admin/tags/{tag}', [TagController::class, 'destroy']);
    Route::get('/admin/tags/{tag}/edit', [TagController::class, 'edit']);
    Route::put('/admin/tags/{tag}', [TagController::class, 'UpdateTagRequest']);
});


