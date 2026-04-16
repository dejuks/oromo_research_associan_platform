<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
         DB::table('user_roles')->insert([

            // Super Admin (optional)
            ['user_id'=>1,'role_id'=>1,'module_id'=>1],

            // Ebook Author
            ['user_id'=>2,'role_id'=>2,'module_id'=>1],

            // Journal Editor
            ['user_id'=>3,'role_id'=>6,'module_id'=>2],

            // Librarian
            ['user_id'=>4,'role_id'=>11,'module_id'=>3],

            // Researcher (Network)
            ['user_id'=>5,'role_id'=>19,'module_id'=>6],

        ]);
    }
}
