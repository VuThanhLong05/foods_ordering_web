<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Customer;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class EnsureGuestCookie
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            return $next($request);
        }

        $cookieName = 'guest_cookie';
        $cookie = $request->cookie($cookieName);

        if (!$cookie) {
            $cookie = (string) Str::uuid();

            cookie()->queue(
                cookie(
                    $cookieName,
                    $cookie,
                    60 * 24 * 30,
                    null,
                    null,
                    false,
                    true
                )
            );
        }

        Customer::firstOrCreate([
            'guest_cookie' => $cookie,
        ]);

        return $next($request);
    }
}
