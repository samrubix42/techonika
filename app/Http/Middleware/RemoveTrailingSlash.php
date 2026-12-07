<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * One URL format site-wide: no trailing slash.
 *   /about/   -> 301 -> /about
 *   /about//  -> 301 -> /about
 *   /about/?x=1 -> 301 -> /about?x=1   (query string kept)
 *
 * The homepage "/" is left alone, and only GET/HEAD are redirected (forms / Livewire POSTs are untouched).
 * Apache already does this in .htaccess; this is the fallback for any other server (nginx, artisan serve).
 * Nothing on the site generates trailing-slash URLs, so this cannot loop.
 */
class RemoveTrailingSlash
{
    public function handle(Request $request, Closure $next): Response
    {
        $path = $request->getPathInfo(); // keeps the trailing slash, unlike $request->path()

        if ($path !== '/' && str_ends_with($path, '/') && $request->isMethodSafe()) {
            $clean = rtrim($path, '/');
            $query = $request->getQueryString();

            return redirect()->to(
                $request->getSchemeAndHttpHost() . $request->getBaseUrl() . $clean . ($query !== null ? '?' . $query : ''),
                301
            );
        }

        return $next($request);
    }
}
