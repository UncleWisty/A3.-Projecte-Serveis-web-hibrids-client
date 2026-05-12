<?php

namespace App\Http\Controllers;

use App\Services\ApiService;

class SubjectController extends Controller
{
    private ApiService $api;

    public function __construct()
    {
        $this->api = new ApiService();
    }

    public function index()
    {
        $subjects = $this->api->get('/subjects');
        if (!is_array($subjects)) {
            $subjects = [];
        }
        return view('subjects.index', ['subjects' => $subjects]);
    }

    public function show(string $id)
    {
        $subject = $this->api->getSingle("/subjects/{$id}");
        return view('subjects.show', ['subject' => $subject]);
    }

    public function create()
    {
        return view('subjects.create');
    }

    public function store()
    {
        $validated = request()->validate([
            'id' => 'required',
            'name' => 'required',
            'courseId' => 'required'
        ]);

        $this->api->post('/subjects', $validated);
        return redirect()->route('subjects.index')->with('success', 'Subject created');
    }

    public function edit(string $id)
    {
        $subject = $this->api->getSingle("/subjects/{$id}");
        return view('subjects.edit', ['subject' => $subject]);
    }

    public function update(string $id)
    {
        $validated = request()->validate([
            'name' => 'required'
        ]);

        $this->api->put("/subjects/{$id}", $validated);
        return redirect()->route('subjects.index')->with('success', 'Subject updated');
    }

    public function destroy(string $id)
    {
        $this->api->delete("/subjects/{$id}");
        return redirect()->route('subjects.index')->with('success', 'Subject deleted');
    }
}
