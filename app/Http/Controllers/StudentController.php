<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use App\Models\Student;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function index(): View
    {
        return view('student.list');
    }

    public function data(Request $request): JsonResponse
    {
        $pageSize = 10;
        $requestedPage = max(1, $request->integer('page', 1));
        $search = trim($request->string('search')->toString());
        $query = Student::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            });
        $total = (clone $query)->count();
        $lastPage = max(1, (int) ceil($total / $pageSize));
        $page = min($requestedPage, $lastPage);
        $students = $query->orderByDesc('id')->take($pageSize)->skip(($page - 1) * $pageSize)->get();

        return response()->json([
            'students' => $students->map(fn (Student $student) => [
                'id' => $student->id,
                'name' => $student->name,
                'email' => $student->email,
                'phone' => $student->phone,
                'show_url' => route('students.show', $student),
                'edit_url' => route('students.edit', $student),
                'delete_url' => route('students.destroy', $student),
                'edit_label' => 'Edit',
                'delete_label' => 'Delete',
                'delete_confirmation' => 'Delete this student?',
            ]),
            'current_page' => $page,
            'last_page' => $lastPage,
        ]);
    }

    public function create(): View
    {
        return view('student.create');
    }

    public function store(StoreStudentRequest $request): RedirectResponse
    {
        $student = Student::create($request->validated());

        return redirect()->route('students.index')
            ->with('success', "Student {$student->name} created successfully.");
    }

    public function show(Student $student): View
    {
        return view('student.detail', compact('student'));
    }

    public function edit(Student $student): View
    {
        return view('student.edit', compact('student'));
    }

    public function update(UpdateStudentRequest $request, Student $student): RedirectResponse
    {
        $student->update($request->validated());

        return redirect()->route('students.show', $student)
            ->with('success', 'Student updated successfully.');
    }

    public function destroy(Student $student): RedirectResponse
    {
        $student->delete();

        return redirect()->route('students.index')
            ->with('success', 'Student deleted successfully.');
    }
}
