<?php

namespace App\Providers;

use App\Models\Course;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::define('view-course', function (User $user, Course $course): bool {
            return $user->id === $course->user_id
                || ($user->role === 'admin' && $user->email !== 'ram@gmail.com');
        });

        Gate::define('manage-course', function (User $user, Course $course): bool {
            return $user->email !== 'ram@gmail.com'
                && ($user->role === 'admin' || $user->id === $course->user_id);
        });

        Gate::define('manage-students', function (User $user): bool {
            return $user->role === 'admin'
                && $user->email === 'np02cs4a240026@bicnepal.edu.np';
        });
    }
}
