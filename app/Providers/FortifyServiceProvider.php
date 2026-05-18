<?php

namespace App\Providers;

use App\Actions\Fortify\CreateNewUser;
use App\Actions\Fortify\ResetUserPassword;
use App\Actions\Fortify\UpdateUserPassword;
use App\Actions\Fortify\UpdateUserProfileInformation;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;
use Laravel\Fortify\Fortify;

class FortifyServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {

     
        Fortify::loginView(fn() => view('auth.login', ['title' => 'Login']));
        Fortify::registerView(fn() => view('auth.register', ['title' => 'Register']));
        Fortify::requestPasswordResetLinkView(fn() => view('auth.forgot-password', ['title' => 'Forgot Password']));
        Fortify::resetPasswordView(fn($request) => view('auth.reset-password', ['request' => $request, 'title' => 'Reset Password']));
        Fortify::verifyEmailView(fn() => view('auth.verify-email', ['title' => 'Verify Email']));

        // User Actions
        Fortify::createUsersUsing(CreateNewUser::class);
        Fortify::updateUserProfileInformationUsing(UpdateUserProfileInformation::class);
        Fortify::updateUserPasswordsUsing(UpdateUserPassword::class);
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);

        // Rate Limiting
        RateLimiter::for('login', function (Request $request) {
            $throttleKey = Str::transliterate(Str::lower($request->input('email', $request->input('student_id', $request->input('teacher_id', '')))) . '|' . $request->ip());
            return Limit::perMinute(maxAttempts: 5)->by($throttleKey);
        });
      // Custom login logic
        // Fortify::authenticateUsing(function (Request $request) {
        //     $role = $request->input('role');
        //     $user = null;

        //     if ($role === 'student') {
        //         $request->validate([
        //             'student_id' => 'required|string',
        //             'password'   => 'required|string',
        //         ]);

        //         $user = User::where('role', 'student')
        //                     ->where('student_id', trim($request->student_id))
        //                     ->first();

        //     } elseif ($role === 'teacher') {
        //         $request->validate([
        //             'teacher_id' => 'required|string',
        //             'password'   => 'required|string',
        //         ]);

        //         $user = User::where('role', 'teacher')
        //                     ->where('teacher_id', trim($request->teacher_id))
        //                     ->first();

        //     } elseif ($role === 'admin') {
        //         $request->validate([
        //             'email'    => 'required|email',
        //             'password' => 'required|string',
        //         ]);

        //         $user = User::where('role', 'admin')
        //                     ->where('email', trim($request->email))
        //                     ->first();
        //     }

        //     if ($user && Hash::check($request->password, $user->password)) {
        //         return $user;
        //     }

        //     return null;
        // });
      Fortify::authenticateUsing(function (\Illuminate\Http\Request $request) {

    $role = $request->role;
    $password = $request->password;

    if ($role === 'admin') {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
        $user = \App\Models\User::where('email', $request->email)
                                ->where('role', 'admin')
                                ->first();
    } elseif ($role === 'student') {
        $request->validate([
            'student_id' => 'required',
            'password' => 'required',
        ]);
        $user = \App\Models\User::where('student_id', $request->student_id)
                                ->where('role', 'student')
                                ->first();
    } elseif ($role === 'teacher') {
        $request->validate([
            'teacher_id' => 'required',
            'password' => 'required',
        ]);
        $user = \App\Models\User::where('teacher_id', $request->teacher_id)
                                ->where('role', 'teacher')
                                ->first();
    } else {
        $user = null;
    }

    if ($user && \Illuminate\Support\Facades\Hash::check($password, $user->password)) {
        return $user;
    }

    return null;
});


    }
}
