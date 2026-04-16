<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        Role::insert([

            // Ebook
            ['id'=>1,'name'=>'admin','module_code'=>'ebook'],
            ['id'=>2,'name'=>'author','module_code'=>'ebook'],
            ['id'=>3,'name'=>'reviewer','module_code'=>'ebook'],
            ['id'=>4,'name'=>'finance','module_code'=>'ebook'],

            // Journal
            ['id'=>5,'name'=>'admin','module_code'=>'journal'],
            ['id'=>6,'name'=>'editor_in_chief','module_code'=>'journal'],
            ['id'=>7,'name'=>'associate_editor','module_code'=>'journal'],
            ['id'=>8,'name'=>'reviewer','module_code'=>'journal'],
            ['id'=>9,'name'=>'author','module_code'=>'journal'],

            // Library
            ['id'=>10,'name'=>'admin','module_code'=>'library'],
            ['id'=>11,'name'=>'librarian','module_code'=>'library'],
            ['id'=>12,'name'=>'member','module_code'=>'library'],

            // Repository
            ['id'=>13,'name'=>'admin','module_code'=>'repository'],
            ['id'=>14,'name'=>'curator','module_code'=>'repository'],
            ['id'=>15,'name'=>'reviewer','module_code'=>'repository'],

            // Wiki
            ['id'=>16,'name'=>'admin','module_code'=>'wiki'],
            ['id'=>17,'name'=>'editor','module_code'=>'wiki'],

            // Network
            ['id'=>18,'name'=>'admin','module_code'=>'network'],
            ['id'=>19,'name'=>'researcher','module_code'=>'network'],
        ]);
    }
}
