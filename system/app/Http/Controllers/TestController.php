<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class TestController extends Controller
{
  public function index()
  {
    return response()->json([
      'status' => 'success',
      'message' => 'コントローラ経由のAPI動作確認OK',
    ]);
  }
}
