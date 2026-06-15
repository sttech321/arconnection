<?php

use App\Team;
use App\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class CreateUserAdmin extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $existingUser = User::whereName('admin');

        if($existingUser->count()){
            return;
        }

        $user = User::create([
            'name' => 'admin',
            'email' => 'admin@arartisan.com',
            'password' => bcrypt('password'),
        ]);
        
        $team = Team::create([
            'owner_id' => $user->id,
            'name' => $user->name,
            'trial_ends_at' => Carbon::today()->addMonths(48)
        ]);

        DB::table('team_users')->insert(['team_id' => $team->id, 'user_id' => $user->id, 'role' => User::ADMIN_ROLE]);
        $user->assignRole(User::ADMIN_ROLE);
    }
}
