<?php


namespace Database\Seeders;


use Illuminate\Database\Seeder;
use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Str;


class PostSeeder extends Seeder
{
/**
* Run the database seeds.
*/
public function run(): void
{

    $users = User::all();


if ($users->count() === 0) {
$this->command->warn('⚠️ No users found. Please seed users first.');
return;
}


foreach ($users as $user) {
for ($i = 1; $i <= 5; $i++) {
Post::create([
'title' => 'Sample Post ' . $i . ' by ' . $user->name,
'content' => Str::random(200),
'user_id' => $user->id,
'created_at' => now()->subDays(rand(1, 30)),
'updated_at' => now(),
]);
}
}


$this->command->info('✅ Posts seeded successfully!');
}
}