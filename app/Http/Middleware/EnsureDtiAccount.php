<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureDtiAccount
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $allowedEmail = strtolower((string) config('services.in_portal.admin_email', 'dti@instituthijauindonesia.or.id'));

        if (!$user || strtolower((string) $user->email) !== $allowedEmail) {
            abort(403, 'Akses CMS Admin DTI khusus untuk akun ' . $allowedEmail);
        }

        return $next($request);
    }
}
