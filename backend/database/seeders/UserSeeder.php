<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::insert([

            [
                'id'=>1,
                'first_name'=>'Super',
                'last_name'=>'Admin',
                'username'=>'superadmin',
                'email'=>'admin@ora.com',
                'password'=>Hash::make('12345678'),
                'is_super_admin'=>true
            ],

            [
                'id'=>2,
                'first_name'=>'Dejene',
                'last_name'=>'Kasa',
                'username'=>'dejene',
                'email'=>'dejene@mail.com',
                'password'=>Hash::make('12345678'),
                'is_super_admin'=>false
            ],

            [
                'id'=>3,
                'first_name'=>'Abel',
                'last_name'=>'Editor',
                'username'=>'editor01',
                'email'=>'editor@mail.com',
                'password'=>Hash::make('12345678'),
                'is_super_admin'=>false
            ],

            [
                'id'=>4,
                'first_name'=>'Sara',
                'last_name'=>'Lib',
                'username'=>'librarian',
                'email'=>'lib@mail.com',
                'password'=>Hash::make('12345678'),
                'is_super_admin'=>false
            ],

            [
                'id'=>5,
                'first_name'=>'Mikael',
                'last_name'=>'Researcher',
                'username'=>'researcher',
                'email'=>'research@mail.com',
                'password'=>Hash::make('12345678'),
                'is_super_admin'=>false
            ],

        ]);
    }
}
