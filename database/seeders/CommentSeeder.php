<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\Comment;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CommentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $blogs = Blog::all();

        if ($blogs->isNotEmpty()) {
            $firstBlog = $blogs->first();

            Comment::firstOrCreate(
                ['blog_id' => $firstBlog->id, 'email' => 'maria@example.com'],
                [
                    'author' => 'Maria Garcia',
                    'content' => 'This is exactly what our school needed! The communication has been so much better since we started using Ednify SMS. Highly recommended!',
                ]
            );

            Comment::firstOrCreate(
                ['blog_id' => $firstBlog->id, 'email' => 'john@example.com'],
                [
                    'author' => 'John Smith',
                    'content' => 'Great insights on parent engagement. We\'ve seen a significant improvement in parent participation in school events after implementing these strategies.',
                ]
            );

            Comment::firstOrCreate(
                ['blog_id' => $firstBlog->id, 'email' => 'sarah@example.com'],
                [
                    'author' => 'Sarah Bennett',
                    'content' => 'Love how simple it is to send mass messages to parents. No more struggling with outdated communication methods!',
                ]
            );

            if ($blogs->count() > 1) {
                $secondBlog = $blogs->get(1);

                Comment::firstOrCreate(
                    ['blog_id' => $secondBlog->id, 'email' => 'admin@school.edu'],
                    [
                        'author' => 'School Administrator',
                        'content' => 'This feature alone has reduced our administrative workload significantly. Our staff can now focus more on student care.',
                    ]
                );
            }
        }
    }
}

