<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Post;
use App\Models\Comment;
use App\Models\Tag;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create users
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        $user1 = User::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        $user2 = User::create([
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        // Create tags
        $tags = collect([
            Tag::create(['name' => 'Laravel', 'slug' => 'laravel']),
            Tag::create(['name' => 'PHP', 'slug' => 'php']),
            Tag::create(['name' => 'JavaScript', 'slug' => 'javascript']),
            Tag::create(['name' => 'API', 'slug' => 'api']),
            Tag::create(['name' => 'Backend', 'slug' => 'backend']),
            Tag::create(['name' => 'Frontend', 'slug' => 'frontend']),
            Tag::create(['name' => 'Database', 'slug' => 'database']),
            Tag::create(['name' => 'Security', 'slug' => 'security']),
        ]);

        // Create posts
        $posts = collect([
            Post::create([
                'user_id' => $admin->id,
                'title' => 'Getting Started with Laravel',
                'slug' => 'getting-started-with-laravel',
                'body' => 'Laravel is a PHP framework for web artisans. It provides an elegant syntax and powerful tools for building modern web applications.',
                'views' => 150,
                'published_at' => now()->subDays(10),
            ]),
            Post::create([
                'user_id' => $admin->id,
                'title' => 'Building RESTful APIs with Laravel',
                'slug' => 'building-restful-apis-with-laravel',
                'body' => 'Learn how to build robust and scalable RESTful APIs using Laravel. This guide covers routing, controllers, validation, and authentication.',
                'views' => 200,
                'published_at' => now()->subDays(5),
            ]),
            Post::create([
                'user_id' => $user1->id,
                'title' => 'PHP Best Practices',
                'slug' => 'php-best-practices',
                'body' => 'Discover the best practices for writing clean, maintainable, and efficient PHP code. Follow these guidelines to improve your development workflow.',
                'views' => 120,
                'published_at' => now()->subDays(3),
            ]),
            Post::create([
                'user_id' => $user1->id,
                'title' => 'JavaScript for Backend Developers',
                'slug' => 'javascript-for-backend-developers',
                'body' => 'A comprehensive guide to JavaScript for backend developers. Learn how to leverage JavaScript for server-side development.',
                'views' => 80,
                'published_at' => now()->subDays(1),
            ]),
            Post::create([
                'user_id' => $user2->id,
                'title' => 'Database Optimization Tips',
                'slug' => 'database-optimization-tips',
                'body' => 'Optimize your database queries and improve application performance with these essential tips and techniques.',
                'views' => 95,
                'published_at' => now(),
            ]),
        ]);

        // Attach tags to posts
        $posts[0]->tags()->attach([$tags[0]->id, $tags[1]->id, $tags[3]->id]);
        $posts[1]->tags()->attach([$tags[0]->id, $tags[3]->id, $tags[4]->id]);
        $posts[2]->tags()->attach([$tags[1]->id, $tags[4]->id]);
        $posts[3]->tags()->attach([$tags[2]->id, $tags[5]->id]);
        $posts[4]->tags()->attach([$tags[6]->id, $tags[4]->id]);

        // Create comments
        Comment::create([
            'user_id' => $user1->id,
            'post_id' => $posts[0]->id,
            'body' => 'Great introduction to Laravel! Very helpful for beginners.',
        ]);

        Comment::create([
            'user_id' => $user2->id,
            'post_id' => $posts[0]->id,
            'body' => 'I learned a lot from this post. Thanks for sharing!',
        ]);

        Comment::create([
            'user_id' => $admin->id,
            'post_id' => $posts[1]->id,
            'body' => 'Excellent guide on building APIs. The examples are clear and practical.',
        ]);

        Comment::create([
            'user_id' => $user1->id,
            'post_id' => $posts[2]->id,
            'body' => 'These best practices are essential for any PHP developer.',
        ]);

        Comment::create([
            'user_id' => $user2->id,
            'post_id' => $posts[3]->id,
            'body' => 'JavaScript is becoming more versatile every day. Great article!',
        ]);
    }
}
