<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;
use Session;

class EducatorAdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $educatorCredentials = Session::get('educatorCredentials');
        $educatorPassword = Session::get('educatorPassword');

        if (!$educatorCredentials || !$educatorPassword) {
            return redirect()->route('educator.panelLogin');
        }

        $educatorCredentials = DB::table('educators')
            ->where(function ($query) use ($educatorCredentials) {
                $query->where('educator_email', $educatorCredentials)
                    ->orWhere('educator_phone', $educatorCredentials);
            })
            ->where('educator_password', $educatorPassword)
            ->first();

        if ($educatorCredentials) {
            return $next($request);
        } else {
            return redirect()->route('educator.panelLogin');
        }
    }
}
