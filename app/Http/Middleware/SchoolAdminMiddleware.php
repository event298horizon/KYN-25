<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;
use Session;

class SchoolAdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $schoolCredentials = Session::get('schoolCredentials');
        $schoolPassword = Session::get('schoolPassword');

        if (!$schoolCredentials || !$schoolPassword) {
            return redirect()->route('school.panelLogin');
        }

        $schoolCredData = DB::table('schools')
            ->where(function ($query) use ($schoolCredentials) {
                $query->where('school_email', $schoolCredentials)
                    ->orWhere('school_phone', $schoolCredentials);
            })
            ->where('school_password', $schoolPassword)
            ->first();

        if ($schoolCredData) {
            return $next($request);
        } else {
            return redirect()->route('school.panelLogin');
        }
    }
}
