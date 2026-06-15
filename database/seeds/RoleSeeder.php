<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use App\User;
use App\Team;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
		Role::firstOrCreate(['name' => User::ADVERTISER_ROLE]);
		Role::firstOrCreate(['name' => User::AUDIENCE_ROLE]);
		Role::firstOrCreate(['name' => User::LICENSED_ROLE]);
		Role::firstOrCreate(['name' => User::LICENSED_GOLD_ROLE]);
		Role::firstOrCreate(['name' => User::LICENSED_PLATINUM_ROLE]);
        Role::firstOrCreate(['name' => User::EDITOR_ROLE]);
        Role::firstOrCreate(['name' => User::PUBLISHER_ROLE]);
        Role::firstOrCreate(['name' => User::ADMIN_ROLE]);

		$email = 'advertiser@arartisan.com';

		$user = User::whereEmail($email);

		if(!Team::count()){
		    return;
        }

		if (!$user->count()) {
			$user = User::create([
				'email' => $email,
				'name' => 'Advertiser',
				'password' => bcrypt('password'),
			]);

            $teamId = Team::first()->id;
            $user->current_team_id = $teamId;
            $user->save();

            DB::table('team_users')->insert(['team_id' => $teamId, 'user_id' => $user->id, 'role' => User::EDITOR_ROLE]);

            $user->assignRole(User::ADVERTISER_ROLE);
		}
    }
}
