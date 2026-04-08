<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;

class VerifyEmailController extends Controller
{
    /**
     * Mark the authenticated user's email address as verified.
     */
    public function __invoke(EmailVerificationRequest $request): RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            if (auth()->user()->role === 'superadmin') {
                return redirect('/superadmin/dashboard');
            } elseif (auth()->user()->role === 'teacher') {
                return redirect('/teacher/dashboard');
            } else {
                return redirect('/student/dashboard');
            }
        }

        if ($request->user()->markEmailAsVerified()) {
            event(new Verified($request->user()));
        }

        if (auth()->user()->role === 'superadmin') {
            return redirect('/superadmin/dashboard');
        } elseif (auth()->user()->role === 'teacher') {
            return redirect('/teacher/dashboard');
        } else {
            return redirect('/student/dashboard');
        }
    }
}
