<?php

namespace App\Providers;

use App\Models\Course;
use App\Models\User;
use Illuminate\Pagination\Paginator;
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
        Paginator::useBootstrapFive();

        // Admin can manage all courses.
        // Normal users can manage only their own courses.
        Gate::define('manage-course', function (User $user, Course $course) {
            return $user->role === 'admin' || $user->id === $course->user_id;
        });

        Gate::define('manage-students', function (User $user) {
            return $user->role === 'admin';
});
    }
}
