<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

// Route::get('/{any}', function () {
//     return view('app');
// })->where('any', '.*');

Route::get('/', function () {
    return 'Laravel動作確認OK';
});

// DB接続確認用
Route::get('/db-check', function () {
    try {
        DB::connection()->getPdo();
        return 'DB接続OK: ' . DB::connection()->getDatabaseName();
    } catch (\Exception $e) {
        return 'DB接続エラー: ' . $e->getMessage();
    }
});

// コントローラ経由の動作確認
Route::get('/test', [App\Http\Controllers\TestController::class, 'index']);
