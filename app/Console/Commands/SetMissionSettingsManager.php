<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('missions:settings-manager
    {user : User ID, email or AD username}
    {--revoke : Remove permission}')]
#[Description('Grant or revoke permission to manage mission settings')]
class SetMissionSettingsManager extends Command
{
    public function handle(): int
    {
        $identifier = trim((string) $this->argument('user'));

        $query = User::query();

        if (ctype_digit($identifier)) {
            $query->where('id', (int) $identifier);
        } else {
            $query->where(function ($query) use ($identifier) {
                $query->where('email', $identifier)
                    ->orWhere('ad_username', $identifier);
            });
        }

        $users = $query->get();

        if ($users->count() !== 1) {
            $this->error(
                'Exactly one user must match. Prefer the numeric user ID.'
            );

            return self::FAILURE;
        }

        $user = $users->first();

        $user->forceFill([
            'can_manage_mission_settings' => ! (bool) $this->option('revoke'),
        ])->save();

        $this->info(
            sprintf(
                'Mission settings permission %s for %s (ID: %s).',
                $this->option('revoke') ? 'revoked' : 'granted',
                $user->name,
                $user->id
            )
        );

        return self::SUCCESS;
    }
}
