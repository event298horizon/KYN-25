<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;
use Session;

class StudentAdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $studentCredentials = Session::get('studentCredentials');
        $studentPassword = Session::get('studentPassword');

        if (!$studentCredentials || !$studentPassword) {
            return redirect()->route('student.panelLogin');
        }

        $studentCredData = DB::table('students')
            ->where(function ($query) use ($studentCredentials) {
                $query->where('student_email', $studentCredentials)
                    ->orWhere('student_phone', $studentCredentials);
            })
            ->where('student_password', $studentPassword)
            ->first();

        if ($studentCredData) {
            return $next($request);
        } else {
            return redirect()->route('student.panelLogin');
        }
    }
}
