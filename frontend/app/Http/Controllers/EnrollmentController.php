<?php

namespace App\Http\Controllers;

use App\Services\ApiService;

class EnrollmentController extends Controller
{
    private ApiService $api;

    public function __construct()
    {
        $this->api = new ApiService();
    }

    public function index()
    {
        $enrollments = $this->api->get('/enrollments');
        if (!is_array($enrollments)) {
            $enrollments = [];
        }
        return view('enrollments.index', ['enrollments' => $enrollments]);
    }

    public function show(string $id)
    {
        $enrollment = $this->api->getSingle("/enrollments/{$id}");
        return view('enrollments.show', ['enrollment' => $enrollment]);
    }

    public function create()
    {
        return view('enrollments.create');
    }

    public function store()
    {
        $validated = request()->validate([
            'id' => 'required',
            'academicYear' => 'required',
            'academicYearEnd' => 'required',
            'studentId' => 'required',
            'isFullCourse' => 'required'
        ]);

        $this->api->post('/enrollments', $validated);
        return redirect()->route('enrollments.index')->with('success', 'Enrollment created');
    }

    public function edit(string $id)
    {
        $enrollment = $this->api->getSingle("/enrollments/{$id}");
        return view('enrollments.edit', ['enrollment' => $enrollment]);
    }

    public function update(string $id)
    {
        $validated = request()->validate([
            'academicYear' => 'required',
            'isFullCourse' => 'required'
        ]);

        $this->api->put("/enrollments/{$id}", $validated);
        return redirect()->route('enrollments.index')->with('success', 'Enrollment updated');
    }

    public function destroy(string $id)
    {
        $this->api->delete("/enrollments/{$id}");
        return redirect()->route('enrollments.index')->with('success', 'Enrollment deleted');
    }
}
