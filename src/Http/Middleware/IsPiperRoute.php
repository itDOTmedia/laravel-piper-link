<?php

namespace Idm\LaravelPiperLink\Http\Middleware;

use Closure;
use Idm\PiperLink\PiperLink;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsPiperRoute
{
    public function __construct(
        protected readonly PiperLink $piperLink
    ) {}

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // No piper route => execute normaly
        if (!$request->is("{$this->piperLink->getRouter()->getRoot()}*")) {
            return $next($request);
        }

        // Piper route exists and gets executed => die
        if ($this->piperLink->route($request->getPathInfo())) {
            die;
        }

        // Piper was found but nothing triggerd => next request
        return $next($request);
    }
}
