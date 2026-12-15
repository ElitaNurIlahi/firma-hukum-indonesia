<?php

namespace App\Http\Middleware;

use App\Support\SiteTexts;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApplySiteTexts
{
    public function handle(Request $request, Closure $next): Response
    {
        SiteTexts::apply();

        return $next($request);
    }
}
