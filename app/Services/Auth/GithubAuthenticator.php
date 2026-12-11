<?php

namespace App\Services\Auth;

use App\Models\User;
use Laravel\Socialite\Contracts\User as GithubUser;

class GithubAuthenticator
{
    public function authenticate(GithubUser $githubUser): User
    {
        $githubId = (string) $githubUser->getId();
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

            $user->update($attributes);

            return $user;
        }

        return User::query()->create($attributes + [
            'github_id' => $githubId,
            'role' => User::ROLE_STUDENT,
        ]);
    }
}