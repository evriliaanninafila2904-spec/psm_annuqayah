<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\PeriodePendaftaran;
use Symfony\Component\HttpFoundation\Response;

class CheckRegistrationPeriod
{
    public function handle(Request $request, Closure $next): Response
    {
        // Jika route tertentu tidak perlu dicek
        if ($this->shouldSkipCheck($request)) {
            return $next($request);
        }

        // Periksa apakah pendaftaran dibuka
        if (!PeriodePendaftaran::hasActivePeriod()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'error' => 'Pendaftaran sedang ditutup',
                    'message' => 'Periode pendaftaran saat ini tidak aktif.'
                ], 403);
            }

            return redirect()->route('home')
                ->with('error', 'Pendaftaran sedang ditutup. Silakan coba lagi nanti.');
        }

        return $next($request);
    }

    protected function shouldSkipCheck(Request $request): bool
    {
        $skipRoutes = [
            'home',
            'login',
            'register',
            'admin.*'
        ];

        foreach ($skipRoutes as $route) {
            if ($request->routeIs($route)) {
                return true;
            }
        }

        return false;
    }
}
