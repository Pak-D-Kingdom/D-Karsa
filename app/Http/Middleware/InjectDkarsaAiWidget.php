<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class InjectDkarsaAiWidget
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! $request->isMethod('GET') || ! $request->routeIs('invitation.show', 'invitation.short')) {
            return $response;
        }

        if (! str_contains((string) $response->headers->get('Content-Type'), 'text/html')) {
            return $response;
        }

        $content = $response->getContent();
        if (! is_string($content) || str_contains($content, 'id="dkarsa-ai-widget"')) {
            return $response;
        }

        $widget = view('partials.ai-widget')->render();
        $response->setContent(str_ireplace('</body>', $widget.'</body>', $content, $replacements));

        return $response;
    }
}
