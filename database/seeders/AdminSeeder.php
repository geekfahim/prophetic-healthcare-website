<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use RuntimeException;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $data = config('admin.seed');
        $data['email'] = Str::lower(trim((string) $data['email']));

        $minimum = app()->environment('local') && config('admin.login_prefill') === true ? 8 : 16;

        if (Validator::make($data, [
            'email' => ['required', 'email', 'max:255'],
            'name' => ['required', 'string', 'max:120'],
            'password' => ['required', 'string', "min:{$minimum}"],
        ])->fails() || strlen($data['password']) > 72 || str_contains($data['password'], "\0")) {
            throw new RuntimeException("Set ADMIN_NAME, ADMIN_EMAIL and ADMIN_PASSWORD ({$minimum}+ characters, at most 72 bytes).");
        }

        // Never replace credentials when the deployment runs this seeder again.
        Admin::firstOrCreate(['email' => $data['email']], [
            'name' => trim($data['name']),
            'password' => Hash::make($data['password']),
        ]);
    }
}
