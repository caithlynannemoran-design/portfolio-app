<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureOwner
{
    public function handle(Request $request, Closure $next): Response
    {
        $ownerEmail = config('services.portfolio.owner_email');

        // Only the portfolio owner may continue; everyone else gets a 403.
        abort_unless(
            $request->user() && $ownerEmail && $request->user()->email === $ownerEmail,
            403,
            'Only the portfolio owner can manage projects.'
        );

        return $next($request);
    }
}
