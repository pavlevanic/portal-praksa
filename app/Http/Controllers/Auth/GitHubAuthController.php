<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\Auth\GithubAuthenticator;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class GitHubAuthController extends Controller
{
    public function redirect(): RedirectResponse
    {
        return Socialite::driver('github')->scopes(['read:user', 'user:email'])->redirect();
    }

    public function callback(GithubAuthenticator $authenticator): RedirectResponse
    {
        try {
            $githubUser = Socialite::driver('github')->user();
            $user = $authenticator->authenticate($githubUser);
        } catch (QueryException $exception) {
            report($exception);

            $message = ($exception->errorInfo[0] ?? null) === '23000'
                ? 'Nalog sa ovom e-adresom već postoji.'
                : 'Prijava preko GitHub-a nije uspela. Pokušajte ponovo.';

            return redirect()->route('login')->with('error', $message);
        } catch (Throwable $exception) {
            report($exception);

            return redirect()
                ->route('login')
                ->with('error', 'Prijava preko GitHub-a nije uspela. Pokušajte ponovo.');
        }

        Auth::login($user);
        request()->session()->regenerate();

        return redirect()->intended(route($user->isMentor() ? 'mentor.dashboard' : 'student.dashboard'));
    }
}
