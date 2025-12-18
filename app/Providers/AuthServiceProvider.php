<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use App\Models\Post;  // Import the Post model
use App\Policies\PostPolicy;  // Import the PostPolicy class

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array
     */
    protected $policies = [
        Post::class => PostPolicy::class,  // Register PostPolicy with the Post model
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        // Register the policies
        $this->registerPolicies();

        // Gate definitions (optional, but can be included)
        Gate::define('update-post', function ($user, $post) {
            return $user->id === $post->user_id; // Check if the authenticated user owns the post
        });

        Gate::define('delete-post', function ($user, $post) {
            return $user->id === $post->user_id; // Check if the authenticated user owns the post
        });
    }
}
