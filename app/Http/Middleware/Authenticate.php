<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;
use App\Http\Controllers\LoginController;


class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
protected function redirectTo(Request $request): ?string
{
    return $request->expectsJson() ? null : route('login');
}
protected function unauthenticated($request, array $guards)
{
    if ($request->expectsJson()) {
        throw new AuthenticationException(
            'Unauthenticated.', $guards, $this->redirectTo($request)
        );
    }

    abort(response()->json(['message' => 'Unauthenticated.'], 401));
}

}
