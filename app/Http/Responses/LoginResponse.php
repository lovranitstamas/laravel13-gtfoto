<?php

namespace App\Http\Responses;

use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

class LoginResponse implements LoginResponseContract
{

  public function toResponse($request)
  {
    return response()->json([
      'data' => auth()->user()
    ], 200);
  }
}
