<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(Request $request): View
    {
        $courses = $request->user()->role === 'admin'
            ? Course::latest()->get()
            : $request->user()->courses()->latest()->get();

        return view('courses.index', compact('courses'));
    }

    public function search(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        $courses = $request->user()->role === 'admin'
            ? Course::query()
            : $request->user()->courses();

        return response()->json(
            $courses->when($search !== '', fn ($query) => $query->where('name', 'like', "%{$search}%"))->latest()->get()
        );
    }

    public function create(): View
    {
        return view('courses.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->user()->courses()->create($this->validated($request));

        return to_route('courses.index')->with('success', 'Course added successfully.');
    }

    public function show(Course $course): View
    {
        Gate::authorize('manage-course', $course);

        return view('courses.show', compact('course'));
    }

    public function edit(Course $course): View
    {
        Gate::authorize('manage-course', $course);

        return view('courses.edit', compact('course'));
    }

    public function update(Request $request, Course $course): RedirectResponse
    {
        Gate::authorize('manage-course', $course);

        $course->update($this->validated($request));

        return to_route('courses.index')->with('success', 'Course updated successfully.');
    }

    public function destroy(Course $course): RedirectResponse
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        return to_route('courses.index')->with('success', 'Course deleted successfully.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:2000'],
            'duration' => ['required', 'integer', 'min:1', 'max:520'],
            'fee' => ['required', 'numeric', 'min:0'],
            'difficulty' => ['required', 'in:Beginner,Intermediate,Advanced'],
        ]);
    }
}
