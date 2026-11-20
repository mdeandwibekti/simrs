<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ImpersonationBannerMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Banner hanya muncul ketika admin sedang impersonasi.
        if (!$request->session()->has('impersonator_id')) {
            return $response;
        }

        // Jangan mengubah response streaming atau file download.
        if (
            $response instanceof StreamedResponse ||
            $response instanceof BinaryFileResponse
        ) {
            return $response;
        }

        // Hanya sisipkan banner pada halaman HTML yang berhasil dimuat.
        if ($response->getStatusCode() !== 200) {
            return $response;
        }

        $contentType = $response->headers->get('Content-Type', '');

        if (!str_contains(strtolower($contentType), 'text/html')) {
            return $response;
        }

        $content = $response->getContent();

        if (!is_string($content) || !str_contains(strtolower($content), '</body>')) {
            return $response;
        }

        $banner = view('components.impersonation-banner')->render();

        $content = str_ireplace(
            '</body>',
            $banner . '</body>',
            $content
        );

        $response->setContent($content);

        return $response;
    }
}
