<?php

namespace App\Http\Controllers\Profile;

use App\Http\Controllers\Controller;
use App\Http\Requests\Profile\UpdateProfileRequest;
use App\Support\Cyrillic;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $user = $request->user();

        $suggestion = in_array($user->name, [$user->github_username, 'GitHub korisnik'], true)
            ? ''
            : Cyrillic::fromLatin($user->name);

        return view('profile.edit', [
            'user' => $user,
            'suggestedName' => $user->name_cyrillic ?: $suggestion,
        ]);
    }

    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $user = $request->user();
        $firstTime = ! $user->hasCompletedProfile();

        $user->update($request->validated() + [
            'profile_completed_at' => $user->profile_completed_at ?? now(),
        ]);

        if ($firstTime) {
            return redirect()
                ->route($user->isMentor() ? 'mentor.dashboard' : 'student.dashboard')
                ->with('success', 'Profil je sačuvan.');
        }

        return redirect()->route('profile.edit')->with('success', 'Profil je sačuvan.');
    }
}