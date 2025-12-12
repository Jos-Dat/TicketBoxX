<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;


class Authenticate extends Middleware
{
  // lấy đường dẫn người dùng sẽ chuyển hướng khi chưa xác thực
  protected function redirectTo($request)
  {
    if(! $request -> expectsJson())
    {
        return route('login');
    }
  }
}
