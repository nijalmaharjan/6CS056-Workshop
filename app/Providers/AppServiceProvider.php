<?php

namespace App\Providers;

use App\Models\Course;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // A user may view/edit/delete a course only if they own it. The admin may manage all.
        Gate::define('manage-course', function (User $user, Course $course) {
            return $user->isAdmin() || $user->id === $course->user_id;
        });
    }
}
