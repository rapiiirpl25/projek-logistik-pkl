<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Leader (L + Dept 9 + No.1 + Tgl 16 + Thn 86 -> L911686)
        User::create([
            'username' => 'Darmadi',
            'code'     => 'L910190',
            'role'     => 'leader',
        ]);

        // 2. Sub Leader (SL + Dept 9 + No.1 + Tgl 10 + Thn 90 -> SL911090)
        User::create([
            'username' => 'Risman',
            'code'     => 'L910290',
            'role'     => 'leader',
        ]);

        // 3. Operator 1 (OP + Dept 9 + No.1 + Tgl 15 + Thn 08 -> OP911508)
        User::create([
            'username' => 'Ega',
            'code'     => 'OP910303',
            'role'     => 'operator',
        ]);

        User::create([
            'username' => 'Ilham',
            'code'     => 'OP910403',
            'role'     => 'operator',
        ]);

        User::create([
            'username' => 'Andri',
            'code'     => 'OP910503',
            'role'     => 'operator',
        ]);

        User::create([
            'username' => 'Syahrul',
            'code'     => 'OP910603',
            'role'     => 'operator',
        ]);

        // 4. Operator 2 (OP + Dept 9 + No.2 + Tgl 25 + Thn 08 -> OP922508)
        User::create([
            'username' => 'Rafi',
            'code'     => 'OP922508',
            'role'     => 'operator',
        ]);
    }
}