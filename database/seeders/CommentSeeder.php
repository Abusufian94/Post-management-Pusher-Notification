<?php


namespace Database\Seeders;


use Illuminate\Database\Seeder;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Str;


class CommentSeeder extends Seeder
{
/**
* Run the database seeds.
*/
public function run(): void
{
$posts = Post::all();
$users = User::all();


if ($posts->count() === 0 || $users->count() === 0) {
$this->command->warn('⚠️ No posts or users found. Please seed them first.');
return;
}


foreach ($posts as $post) {
for ($i = 1; $i <= rand(3, 10); $i++) {
Comment::create([
'body' => 'Comment ' . $i . ' on post ID ' . $post->id . ' — ' . Str::random(50),
'user_id' => $users->random()->id,
'post_id' => $post->id,
'created_at' => now()->subDays(rand(1, 10)),
'updated_at' => now(),
]);
}
}


$this->command->info('💬 Comments seeded successfully!');
}
}