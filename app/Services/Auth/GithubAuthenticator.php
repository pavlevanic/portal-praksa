<?php

namespace App\Services\Auth;

use App\Models\User;
use Laravel\Socialite\Contracts\User as GithubUser;

class GithubAuthenticator
{
    public function authenticate(GithubUser $githubUser): User
    {
        $githubId = (string) $githubUser->getId();
        $isMentor = in_array($githubId, config('portal.mentor_github_ids', []), true);

        $attributes = [
            'name' => $githubUser->getName() ?: $githubUser->getNickname() ?: 'GitHub korisnik',
            'email' => $githubUser->getEmail(),
            'github_username' => $githubUser->getNickname() ?: 'user-'.$githubId,
            'avatar_url' => $githubUser->getAvatar(),
        ];

        $user = User::query()->where('github_id', $githubId)->first();

        if ($user) {
            if ($user->email !== null || $attributes['email'] === null) {
                unset($attributes['email']);
            }

            if ($isMentor) {
                $attributes['role'] = User::ROLE_MENTOR;
            }

            $user->update($attributes);

            return $user;
        }

        return User::query()->create($attributes + [
            'github_id' => $githubId,
            'role' => $isMentor ? User::ROLE_MENTOR : User::ROLE_STUDENT,
        ]);
    }
}