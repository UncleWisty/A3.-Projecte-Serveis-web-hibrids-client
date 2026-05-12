<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Details</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f5f5f5; padding: 20px; }
        main { max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        h1 { color: #333; margin-bottom: 20px; }
        .detail { margin-bottom: 15px; }
        .label { font-weight: bold; color: #666; font-size: 12px; text-transform: uppercase; }
        .value { color: #333; font-size: 16px; margin-top: 5px; }
        .btn { display: inline-block; padding: 10px 20px; background: #0969da; color: white; text-decoration: none; border-radius: 4px; border: none; cursor: pointer; }
        .btn:hover { background: #0860ca; }
    </style>
</head>
<body>
    <main>
        <h1>Student Details</h1>
        <a href="/students" class="btn">Back</a>

        <div class="detail">
            <div class="label">ID</div>
            <div class="value">{{ is_array($student) ? ($student['id'] ?? '-') : (is_object($student) ? ($student->id ?? '-') : '-') }}</div>
        </div>

        <div class="detail">
            <div class="label">Email</div>
            <div class="value">{{ is_array($student) ? ($student['email'] ?? '-') : (is_object($student) ? ($student->email ?? '-') : '-') }}</div>
        </div>

        @php
        $enrollments = is_array($student) ? ($student['enrollments'] ?? []) : ($student->enrollments ?? []);
        @endphp
        @if (!empty($enrollments))
            <div class="detail">
                <div class="label">Enrollments</div>
                <div class="value">
                    @foreach ($enrollments as $enrollment)
                        <div style="margin-top: 10px; padding: 10px; background: #f9f9f9; border-radius: 4px;">
                            Year: {{ is_array($enrollment) ? $enrollment['academicYear'] : $enrollment->academicYear }} | 
                            Full Course: {{ (is_array($enrollment) ? $enrollment['isFullCourse'] : $enrollment->isFullCourse) ? 'Yes' : 'No' }}
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </main>
</body>
</html>
