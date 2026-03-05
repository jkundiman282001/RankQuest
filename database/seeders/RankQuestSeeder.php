<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Rank;
use App\Models\Subject;
use App\Models\Module;
use App\Models\User;

class RankQuestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Create Nursery Rank
        $nursery = Rank::firstOrCreate([
            'name' => 'Nursery'
        ], [
            'sequence' => 1,
            'description' => 'The beginning of your journey!',
            'badge_image' => 'badges/nursery.png',
        ]);

        // 2. Create Subjects for Nursery
        $math = Subject::firstOrCreate([
            'rank_id' => $nursery->id,
            'name' => 'Mathematics'
        ], [
            'description' => 'Learn numbers and shapes.',
            'icon' => 'icons/math.png',
        ]);

        $english = Subject::firstOrCreate([
            'rank_id' => $nursery->id,
            'name' => 'English'
        ], [
            'description' => 'Learn the alphabet and simple words.',
            'icon' => 'icons/english.png',
        ]);

        // 3. Create Modules for Math
        Module::firstOrCreate([
            'subject_id' => $math->id,
            'title' => 'Counting 1 to 10'
        ], [
            'content' => 'Let\'s count together! 1, 2, 3...',
            'type' => 'video',
            'order' => 1,
        ]);

        Module::firstOrCreate([
            'subject_id' => $math->id,
            'title' => 'Basic Shapes'
        ], [
            'content' => 'This is a Circle. This is a Square.',
            'type' => 'text',
            'order' => 2,
        ]);

        // 4. Create Modules for English
        Module::firstOrCreate([
            'subject_id' => $english->id,
            'title' => 'The Alphabet Song'
        ], [
            'content' => 'A B C D E F G...',
            'type' => 'video',
            'order' => 1,
        ]);

        // Create a test user
        User::firstOrCreate([
            'email' => 'student@rankquest.com',
        ], [
            'name' => 'Test Student',
            'password' => bcrypt('password'),
        ]);
    }
}
