<?php

namespace App\Http\Controllers;

use App\Services\ApiService;

class TeacherController extends Controller
{
    private ApiService $api;

    public function __construct()
    {
        $this->api = new ApiService();
    }

    public function index()
    {
        $teachers = $this->api->get('/teachers');
        if (!is_array($teachers)) {
            $teachers = [];
        }
        return view('teachers.index', ['teachers' => $teachers]);
    }

    public function show(string $id)
    {
        $teacher = $this->api->getSingle("/teachers/{$id}");
        return view('teachers.show', ['teacher' => $teacher]);
    }

    public function create()
    {
        return view('teachers.create');
    }

    public function store()
    {
        $validated = request()->validate([
            'id' => 'required',
            'name' => 'required'
        ]);

        $this->api->post('/teachers', $validated);
        return redirect()->route('teachers.index')->with('success', 'Teacher created');
    }

    public function edit(string $id)
    {
        $teacher = $this->api->getSingle("/teachers/{$id}");
        return view('teachers.edit', ['teacher' => $teacher]);
    }

    public function update(string $id)
    {
        $validated = request()->validate([
            'email' => 'required|email'
        ]);

        $this->api->put("/teachers/{$id}", $validated);
        return redirect()->route('teachers.index')->with('success', 'Teacher updated');
    }

    public function destroy(string $id)
    {
        $this->api->delete("/teachers/{$id}");
        return redirect()->route('teachers.index')->with('success', 'Teacher deleted');
    }
}
