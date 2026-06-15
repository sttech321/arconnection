<?php

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
         $this->call(CategoriesSeeder::class);
         $this->call(RoleSeeder::class);
         $this->call(PlansTableSeederProduction::class);
         $this->call(CreateUserAdmin::class);
    }
}
