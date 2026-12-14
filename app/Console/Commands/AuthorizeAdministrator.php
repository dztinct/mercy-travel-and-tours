<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class AuthorizeAdministrator extends Command
{
    protected $signature = 'mercy:authorize-admin {email : Email of an existing, authorized administrator account}';

    protected $description = 'Grant administrator access to an existing account through trusted CLI access only';

    public function handle(): int
    {
        $user = User::where('email', $this->argument('email'))->first();
        if (! $user) {
            $this->error('Account not found. Create the authorized account with make:filament-user first.');

            return self::FAILURE;
        }

        $user->forceFill(['is_admin' => true])->save();
        $this->info('Administrator access enabled for the specified account.');

        return self::SUCCESS;
    }
}
