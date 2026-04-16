<?php

namespace Database\Seeders;

use App\Models\Module;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ModuleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        Module::insert([
            ['id'=>1,'name'=>'Ebook System','code'=>'ebook'],
            ['id'=>2,'name'=>'Journal System','code'=>'journal'],
            ['id'=>3,'name'=>'Library System','code'=>'library'],
            ['id'=>4,'name'=>'Repository System','code'=>'repository'],
            ['id'=>5,'name'=>'Wikipedia System','code'=>'wiki'],
            ['id'=>6,'name'=>'Research Network','code'=>'network'],
        ]);
    }
}
