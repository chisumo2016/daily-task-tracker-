<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\ResetPasswordRequest;
use App\Http\Requests\SendPasswordResetEmailRequest;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class PasswordResetController extends Controller
{
    public function showForgetPasswordForm()
    {

        return view('auth.forgot-password');
    }

    public function sendPasswordResetEmail(SendPasswordResetEmailRequest $request)
    {
        $email = $request->string('email');

        $status = Password::sendResetLink(['email' => $email]);

        logger()->debug($status);

        return back()->with('status', 'if an account with this email exists, we will send a password reset link to you shortly .');
    }

    public function showResetPasswordForm(#[\SensitiveParameter] string $token, Request $request)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->string('email'),
        ]);
    }

    public function resetPassword(ResetPasswordRequest $request)
    {
        $requestData = $request->validated();

        $status = Password::reset($requestData, function (User $user, #[\SensitiveParameter] string $newPassword) {
            $user->password = Hash::make($newPassword);
            $user->remember_token = Str::random(60);
            $user->save();

            event(new PasswordReset($user));
        });

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')->with('status', __($status)); //en langu
        }

        logger()->debug('Password reset failed', ['status' => $status , 'email' => $requestData['email'] ?? null]);

       return back()->withInput($request->only('email'))->withErrors(['email' => 'Failed to reset your password.']);
        //return back()->withInput()->withErrors(['email' => $request->string('email')]);
    }
}
