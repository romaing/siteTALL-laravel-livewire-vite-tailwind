<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BlockDevRequests
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $uri = $request->getRequestUri();

        // Bloquer les requêtes problématiques
        if (preg_match('/\.(js|css)\.map$/', $uri) ||
            str_contains($uri, 'installHook.js.map') ||
            str_contains($uri, '%3C') ||
            str_contains($uri, '%3E') ||
            str_contains($uri, 'anonymous code')) {
            return response('', 200, [
                'Content-Type' => 'text/plain',
                'X-SourceMap' => 'none'
            ]);
        }

        $response = $next($request);

        // Ajouter des headers pour désactiver les source maps
        if ($response instanceof \Illuminate\Http\Response) {
            $response->headers->set('X-SourceMap', 'none');
            $response->headers->set('SourceMap', 'none');
        }

        return $response;
    }
}
