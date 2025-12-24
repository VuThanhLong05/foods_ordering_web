<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Customer;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureGuestCookie
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $cookie_name = 'guest_cookie';
        if (!$request->cookie($cookie_name)) {
            $cookie = Str::uuid()->toString();
            $customer = Customer::create([
                'guest_cookie' => $cookie
            ]);
            
            cookie()->queue($cookie_name, $cookie, 60 * 24 * 30);
            $request->cookies->set($cookie_name, $cookie);
                
        }
        return $next($request);
    }
}
