<?php

namespace App\Http\Controllers;

use App\Services\ApiService;

class StudentController extends Controller
{
    private ApiService $api;

    public function __construct()
    {
        $this->api = new ApiService();
    }

    public function index()
    {
        $students = $this->api->get('/students');
        if (!is_array($students)) {
            $students = [];
        }

        $apiError = $this->api->getLastError();
        return \view('students.index', [
            'students' => $students,
            'apiError' => $apiError,
        ]);
    }

    public function show(string $id)
    {
        $student = $this->api->getSingle("/students/{$id}");
        return \view('students.show', ['student' => $student]);
    }

    public function create()
    {
        return \view('students.create');
    }

    public function store()
    {
        $validated = \request()->validate([
            'id' => 'nullable|string|max:36',
            'email' => 'required|email'
        ]);

        $payload = [
            'email' => $validated['email'],
        ];

        if (!empty($validated['id'])) {
            $payload['id'] = $validated['id'];
        }

        $created = $this->api->post('/students', $payload);
        if (empty($created)) {
            $error = $this->api->getLastError() ?? 'Could not create student. Please try again.';
            return \back()->withInput()->withErrors(['api' => $error]);
        }

        return \redirect()->route('students.index')->with('success', 'Student created');
    }

    public function edit(string $id)
    {
        $student = $this->api->getSingle("/students/{$id}");
        return \view('students.edit', ['student' => $student]);
    }

    public function update(string $id)
    {
        $validated = \request()->validate([
            'email' => 'required|email'
        ]);

        $updated = $this->api->put("/students/{$id}", $validated);
        if (empty($updated)) {
            $error = $this->api->getLastError() ?? 'Could not update student. Please try again.';
            return \back()->withInput()->withErrors(['api' => $error]);
        }

        return \redirect()->route('students.index')->with('success', 'Student updated');
    }

    public function destroy(string $id)
    {
        $this->api->delete("/students/{$id}");
        if ($this->api->getLastError() !== null) {
            return \redirect()->route('students.index')->with('error', $this->api->getLastError());
        }

        return \redirect()->route('students.index')->with('success', 'Student deleted');
    }
}
