<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enrollments</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f5f5f5; padding: 20px; }
        main { max-width: 1200px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        h1 { color: #333; margin-bottom: 20px; }
        .btn { display: inline-block; padding: 10px 20px; background: #0969da; color: white; text-decoration: none; border-radius: 4px; border: none; cursor: pointer; }
        .btn:hover { background: #0860ca; }
        .btn-danger { background: #dc3545; }
        .btn-danger:hover { background: #c82333; }
        .btn-small { padding: 5px 10px; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f9f9f9; font-weight: bold; }
        tr:hover { background: #f0f0f0; }
        .alert { padding: 15px; background: #d4edda; color: #155724; border-radius: 4px; margin-bottom: 20px; }
        .no-data { text-align: center; color: #999; padding: 30px; }
    </style>
</head>
<body>
    <main>
        <h1>Enrollments</h1>
        <a href="/" class="btn">Home</a>
        <a href="/enrollments/create" class="btn">Add Enrollment</a>
        
        @if (session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        @if (empty($enrollments))
            <div class="no-data">No enrollments found</div>
        @else
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Academic Year</th>
                        <th>Full Course</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($enrollments as $enrollment)
                        @php
                        if (!is_array($enrollment) && !is_object($enrollment)) {
                            continue;
                        }
                        $id = is_array($enrollment) ? ($enrollment['id'] ?? '') : ($enrollment->id ?? '');
                        $year = is_array($enrollment) ? ($enrollment['academicYear'] ?? '') : ($enrollment->academicYear ?? '');
                        $full = is_array($enrollment) ? ($enrollment['isFullCourse'] ?? false) : ($enrollment->isFullCourse ?? false);
                        @endphp
                        @if ($id)
                        <tr>
                            <td>{{ $id }}</td>
                            <td>{{ $year }}</td>
                            <td>{{ $full ? 'Yes' : 'No' }}</td>
                            <td>
                                <a href="/enrollments/{{ $id }}" class="btn btn-small">View</a>
                                <a href="/enrollments/{{ $id }}/edit" class="btn btn-small">Edit</a>
                                <form style="display:inline;" method="POST" action="/enrollments/{{ $id }}" onsubmit="return confirm('Delete?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-small">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @endif
                    @empty
                        <tr>
                            <td colspan="4" style="text-align:center; padding: 20px;">No enrollments found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        @endif
    </main>
</body>
</html>
