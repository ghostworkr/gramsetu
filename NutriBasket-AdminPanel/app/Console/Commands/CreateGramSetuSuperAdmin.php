<?php

namespace App\Console\Commands;

use App\Models\Admin;
use App\Models\AdminRole;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class CreateGramSetuSuperAdmin extends Command
{
    protected $signature = 'gramsetu:make-super-admin {email? : Email address for the Super Admin}';
    protected $description = 'Create or update the first GramSetu Super Admin account interactively';

    public function handle(): int
    {
        foreach (['admins', 'admin_roles'] as $table) {
            if (!Schema::hasTable($table)) {
                $this->error("Required table [{$table}] does not exist. Run the application's database migrations first.");
                return self::FAILURE;
            }
        }

        $email = strtolower(trim((string) ($this->argument('email') ?: $this->ask('Super Admin email'))));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Enter a valid email address.');
            return self::FAILURE;
        }

        $firstName = trim((string) $this->ask('First name', 'GramSetu'));
        $lastName = trim((string) $this->ask('Last name', 'Administrator'));
        $phone = preg_replace('/[^0-9+]/', '', (string) $this->ask('Admin phone number (10-20 digits)'));
        if (strlen(preg_replace('/\\D/', '', $phone)) < 10 || strlen(preg_replace('/\\D/', '', $phone)) > 20) {
            $this->error('Enter a valid phone number containing 10 to 20 digits.');
            return self::FAILURE;
        }
        $password = (string) $this->secret('Set a new Super Admin password (input hidden)');
        $confirmation = (string) $this->secret('Confirm password');

        if (strlen($password) < 12 || $password !== $confirmation) {
            $this->error('Passwords must match and contain at least 12 characters.');
            return self::FAILURE;
        }

        if (!$this->confirm("Create/update the Super Admin account for {$email}?", false)) {
            $this->warn('No changes made.');
            return self::SUCCESS;
        }

        DB::transaction(function () use ($email, $firstName, $lastName, $phone, $password) {
            $role = AdminRole::query()->find(1);
            if (!$role) {
                $role = new AdminRole();
                $role->id = 1;
            }
            $role->name = 'Super Admin';
            $role->modules = json_encode([]);
            $role->status = true;
            $role->save();

            $admin = Admin::query()->firstOrNew(['email' => $email]);
            $admin->f_name = $firstName !== '' ? $firstName : 'GramSetu';
            $admin->l_name = $lastName !== '' ? $lastName : 'Administrator';
            $admin->phone = $phone;
            $admin->password = Hash::make($password);
            $admin->role_id = 1;
            $admin->zone_id = null;
            $admin->is_logged_in = true;
            $admin->save();
        });

        $this->info('GramSetu Super Admin account is ready.');
        $this->line('Admin login: use the existing Admin Panel login page with the email and password just entered.');
        return self::SUCCESS;
    }
}
