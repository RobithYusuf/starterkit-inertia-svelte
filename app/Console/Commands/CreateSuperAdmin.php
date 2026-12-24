<?php

namespace App\Console\Commands;

use App\Enums\RoleName;
use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Spatie\Permission\Models\Role;

use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

#[Signature('user:create-super-admin {--name= : Full name} {--email= : Email address}')]
#[Description('Create a super admin, or promote an existing user')]
class CreateSuperAdmin extends Command
{
    public function handle(): int
    {
        $email = Str::lower($this->option('email') ?? text('Email address', required: true));
        $user = User::where('email', $email)->first();

        if ($user) {
            if (! $this->confirm("{$email} already exists. Make this user a super admin?")) {
                return self::FAILURE;
            }

            $this->promote($user);
            $this->components->info("{$email} is now a super admin.");

            return self::SUCCESS;
        }

        $input = [
            'email' => $email,
            'name' => $this->option('name') ?? text('Full name', required: true),
            'password' => password('Password', required: true),
        ];

        $validator = Validator::make($input, [
            'email' => ['required', 'email', 'max:255'],
            'name' => ['required', 'string', 'max:255'],
            'password' => ['required', Password::defaults()],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->components->error($error);
            }

            return self::FAILURE;
        }

        DB::transaction(function () use ($input): void {
            $user = new User($input);
            $user->email_verified_at = now();
            $user->save();

            $this->promote($user);
        });

        $this->components->info("Super admin {$email} created.");

        return self::SUCCESS;
    }

    private function promote(User $user): void
    {
        $user->syncRoles([Role::findOrCreate(RoleName::SuperAdmin->value)]);
    }
}
