<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;
use Session;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $adminCredentials = Session::get('adminCredentials');
        $adminPassword = Session::get('adminPassword');

        if (!$adminCredentials || !$adminPassword) {
            return redirect()->route('admin.panelLogin');
        }

        $adminCredData = DB::table('admin')
            ->where(function ($query) use ($adminCredentials) {
                $query->where('admin_email', $adminCredentials)
                    ->orWhere('admin_phone', $adminCredentials);
            })
            ->where('admin_password', $adminPassword)
            ->first();

        if ($adminCredData) {
            return $next($request);
        } else {
            return redirect()->route('admin.panelLogin');
        }
    }
}
