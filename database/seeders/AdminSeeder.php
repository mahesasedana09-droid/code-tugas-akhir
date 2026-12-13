<?php

namespace Database\Seeders;

use App\Models\Outlet;
use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Satu akun admin untuk setiap cabang. Kata sandi awal sama dan wajib
     * diganti melalui menu Ubah Kata Sandi.
     */
    public function run(): void
    {
        $accounts = [
            ['Central', 'admin@matsuprinting.id', 'Admin Central'],
            ['Matsu Printing Sibangkaja', 'sibangkaja@matsuprinting.id', 'Admin Sibangkaja'],
            ['Matsu Printing Peguyangan', 'peguyangan@matsuprinting.id', 'Admin Peguyangan'],
        ];

        foreach ($accounts as [$outletName, $email, $name]) {
            $user = User::query()->firstOrNew(['email' => $email]);
            $user->fill([
                'name' => $name,
                'outlet_id' => Outlet::where('name', $outletName)->value('id'),
            ]);
            if (! $user->exists) {
                $user->password = 'matsu12345';
            }
            $user->save();
        }
    }
}
