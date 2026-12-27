<?php

namespace App\Console\Commands;

use App\Models\Admin;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

class CreateAdmin extends Command
{
    protected $signature = 'admin:create {username=admin : Admin username}';

    protected $description = 'Create an admin account or reset its password';

    public function handle(): int
    {
        $password = $this->secret('Password (at least 8 characters)');
        $confirmation = $this->secret('Confirm password');

        $validator = Validator::make([
            'username' => $this->argument('username'),
            'password' => $password,
            'password_confirmation' => $confirmation,
        ], [
            'username' => ['required', 'string', 'max:191'],
            'password' => ['required', 'string', 'min:8', 'max:72', 'confirmed'],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }
            return self::FAILURE;
        }

        $admin = Admin::firstOrNew(['username' => $this->argument('username')]);
        $admin->password = $password;
        $admin->save();

        $this->info('Admin account saved: ' . $admin->username);

        return self::SUCCESS;
    }
}
