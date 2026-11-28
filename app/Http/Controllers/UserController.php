<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{

  /**
   * Get user
   *
   * @return JsonResponse
   */
  public function me(): JsonResponse
  {
    return response()->json(['data' => User::find(auth()->user()->id)], 200);
  }
}
