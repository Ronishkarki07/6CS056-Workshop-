<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Models\Course;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        return view('course.list', [
            'courses' => $user->role === 'admin' && $user->email !== 'ram@gmail.com'
                ? Course::latest()->orderByDesc('id')->get()
                : $user->courses()->latest()->orderByDesc('id')->get(),
        ]);
    }

    public function search(Request $request): JsonResponse
    {
        $user = $request->user();
        $query = $user->role === 'admin' && $user->email !== 'ram@gmail.com'
            ? Course::query()
            : $user->courses();

        $search = trim($request->string('search')->toString());

        $courses = $query
            ->when($search !== '', fn ($query) => $query->where('name', 'like', "%{$search}%"))
            ->latest()
            ->orderByDesc('id')
            ->get();

        return response()->json([
            'courses' => $courses->map(fn (Course $course) => [
                'id' => $course->id,
                'name' => $course->name,
                'duration' => $course->duration,
                'fee' => number_format((float) $course->fee, 2),
                'difficulty' => $course->difficulty,
                'is_active' => $course->is_active,
                'show_url' => route('courses.show', $course),
                'edit_url' => Gate::allows('manage-course', $course) ? route('courses.edit', $course) : null,
                'delete_url' => Gate::allows('manage-course', $course) ? route('courses.destroy', $course) : null,
                'edit_label' => 'Edit',
                'delete_label' => 'Delete',
                'delete_confirmation' => 'Delete this course?',
            ]),
        ]);
    }

    public function create(): View
    {
        return view('course.create');
    }

    public function store(StoreCourseRequest $request): RedirectResponse
    {
        $request->user()->courses()->create($request->validated());

        return redirect()->route('courses.index')
            ->with('success', 'Course created successfully.');
    }

    public function show(Course $course): View
    {
        Gate::authorize('view-course', $course);

        return view('course.detail', compact('course'));
    }

    public function edit(Course $course): View
    {
        Gate::authorize('manage-course', $course);

        return view('course.edit', compact('course'));
    }

    public function update(UpdateCourseRequest $request, Course $course): RedirectResponse
    {
        Gate::authorize('manage-course', $course);

        $course->update($request->validated());

        return redirect()->route('courses.show', $course)
            ->with('success', 'Course updated successfully.');
    }

    public function destroy(Course $course): RedirectResponse
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        return redirect()->route('courses.index')
            ->with('success', 'Course deleted successfully.');
    }
}
