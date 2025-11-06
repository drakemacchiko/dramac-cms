<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tenant;
use App\Models\Category;
use App\Models\Tag;
use App\Models\Post;
use App\Models\Page;
use App\Models\User;

class ContentSeeder extends Seeder
{
    public function run(): void
    {
        $tenants = Tenant::where('active', true)->get();

        foreach ($tenants as $tenant) {
            // Create categories for this tenant
            $categories = Category::factory()->count(5)->create([
                'tenant_id' => $tenant->id,
            ]);

            // Create tags for this tenant
            $tags = Tag::factory()->count(10)->create([
                'tenant_id' => $tenant->id,
            ]);

            // Get tenant users to assign as authors
            $tenantUsers = User::where('tenant_id', $tenant->id)->get();
            $author = $tenantUsers->first();

            if (!$author) continue;

            // Create pages for this tenant
            Page::factory()->published()->count(5)->create([
                'tenant_id' => $tenant->id,
            ]);

            Page::factory()->draft()->count(2)->create([
                'tenant_id' => $tenant->id,
            ]);

            // Create posts for this tenant
            $posts = Post::factory()->published()->count(8)->create([
                'tenant_id' => $tenant->id,
                'author_id' => $author->id,
            ]);

            Post::factory()->draft()->count(3)->create([
                'tenant_id' => $tenant->id,
                'author_id' => $author->id,
            ]);

            Post::factory()->scheduled()->count(2)->create([
                'tenant_id' => $tenant->id,
                'author_id' => $author->id,
            ]);

            // Attach categories and tags to posts
            foreach ($posts as $post) {
                $post->categories()->attach(
                    $categories->random(rand(1, 3))->pluck('id')->toArray()
                );
                $post->tags()->attach(
                    $tags->random(rand(2, 5))->pluck('id')->toArray()
                );
            }
        }
    }
}