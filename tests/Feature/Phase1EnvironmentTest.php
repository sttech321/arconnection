<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class Phase1EnvironmentTest extends TestCase
{
    /** @test */
    public function database_connection_works()
    {
        $this->assertNotNull(DB::connection()->getPdo());
    }

    /** @test */
    public function all_migrations_have_run()
    {
        $pending = collect(DB::select('SELECT migration FROM migrations'))
            ->pluck('migration');

        $files = collect(glob(database_path('migrations/*.php')))
            ->map(function ($path) {
                return pathinfo($path, PATHINFO_FILENAME);
            });

        $missing = $files->diff($pending);

        $this->assertTrue(
            $missing->isEmpty(),
            'Pending migrations: '.$missing->implode(', ')
        );
    }

    /** @test */
    public function licensed_users_stats_table_exists()
    {
        $this->assertTrue(Schema::hasTable('licensed_users_stats'));
    }

    /** @test */
    public function seed_data_is_present()
    {
        $this->assertGreaterThanOrEqual(8, DB::table('roles')->count(), 'Run RoleSeeder');
        $this->assertGreaterThanOrEqual(1, DB::table('categories')->count(), 'Run CategoriesSeeder');
        $this->assertGreaterThanOrEqual(1, DB::table('plans')->count(), 'Run PlansTableSeeder');
        $this->assertGreaterThanOrEqual(1, DB::table('oauth_clients')->count(), 'Run passport:install');
    }

    /** @test */
    public function public_storage_link_or_directory_exists()
    {
        $this->assertTrue(
            file_exists(public_path('storage')) || file_exists(storage_path('app/public')),
            'Run php artisan storage:link'
        );
    }
}
