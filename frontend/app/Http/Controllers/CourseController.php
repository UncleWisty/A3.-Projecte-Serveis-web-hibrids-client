<?php

namespace App\Http\Controllers;

use App\Services\ApiService;

class CourseController extends Controller
{
    private ApiService $api;

    public function __construct()
    {
        $this->api = new ApiService();
    }

    public function index()
    {
        $courses = $this->api->get('/courses');
        if (!is_array($courses)) {
            $courses = [];
        }
        return view('courses.index', ['courses' => $courses]);
    }

    public function show(string $id)
    {
        $course = $this->api->getSingle("/courses/{$id}");
        return view('courses.show', ['course' => $course]);
    }

    public function create()
    {
        return view('courses.create');
    }

    public function store()
    {
        $validated = request()->validate([
            'id' => 'required',
            'name' => 'required'
        ]);

        $this->api->post('/courses', $validated);
        return redirect()->route('courses.index')->with('success', 'Course created');
    }

    public function edit(string $id)
    {
        $course = $this->api->getSingle("/courses/{$id}");
        return view('courses.edit', ['course' => $course]);
    }

    public function update(string $id)
    {
        $validated = request()->validate([
            'name' => 'required'
        ]);

        $this->api->put("/courses/{$id}", $validated);
        return redirect()->route('courses.index')->with('success', 'Course updated');
    }

    public function destroy(string $id)
    {
        $this->api->delete("/courses/{$id}");
        return redirect()->route('courses.index')->with('success', 'Course deleted');
    }
}
