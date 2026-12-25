<?php

namespace App\Http\Middleware;

use App\Services\ThemeService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class InjectDynamicTheme
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $contentType = $response->headers->get('Content-Type', '');
        if (!str_contains($contentType, 'text/html') && $contentType !== '') {
            return $response;
        }

        $content = $response->getContent();
        if (is_string($content) && stripos($content, '</head>') !== false && class_exists(ThemeService::class)) {
            $themeTags = ThemeService::renderHeadTags();
            $content = preg_replace('/<\/head>/i', $themeTags . "\n</head>", $content, 1);
            $response->setContent($content);
        }

        return $response;
    }
}
