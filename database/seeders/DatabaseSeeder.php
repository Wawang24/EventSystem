<?php
namespace Database\Seeders;
use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = new User(['name' => 'Admin', 'email' => 'admin@eventsystem.test', 'password' => 'Admin@12345']);
        $admin->role = 'admin'; $admin->save();
        $u1 = User::create(['name' => 'User One', 'email' => 'user1@eventsystem.test', 'password' => 'User1@12345']);
        $u2 = User::create(['name' => 'User Two', 'email' => 'user2@eventsystem.test', 'password' => 'User2@12345']);
        foreach ([$u1, $u2] as $i => $u) {
            $u->events()->create(['title' => "Sample Event ".($i+1), 'description' => 'Seeded event',
                'location' => 'Danao City', 'event_date' => now()->addDays(7 + $i)]);
        }
    }
}
