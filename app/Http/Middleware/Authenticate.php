<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Authenticate
{
    public function handle(Request $request, Closure $next): Response
    {
        return $next($request);
    }

    /** @phpstan-ignore-next-line */
    protected function redirectTo($request)
    {
        if (! $request->expectsJson()) {
            return redirect('/login');
        }
    }
}
