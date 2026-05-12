<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enrollment Details</title>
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
        <h1>Enrollment Details</h1>
        <a href="/enrollments" class="btn">Back</a>

        <div class="detail">
            <div class="label">ID</div>
            <div class="value">{{ is_array($enrollment) ? ($enrollment['id'] ?? '-') : (is_object($enrollment) ? ($enrollment->id ?? '-') : '-') }}</div>
        </div>

        <div class="detail">
            <div class="label">Academic Year</div>
            <div class="value">{{ is_array($enrollment) ? ($enrollment['academicYear'] ?? '-') : (is_object($enrollment) ? ($enrollment->academicYear ?? '-') : '-') }}</div>
        </div>

        <div class="detail">            <div class=\"label\">Academic Year End</div>
            <div class=\"value\">{{ is_array($enrollment) ? ($enrollment['academicYearEnd'] ?? '-') : (is_object($enrollment) ? ($enrollment->academicYearEnd ?? '-') : '-') }}</div>
        </div>

        <div class=\"detail\">
            <div class=\"label\">Student ID</div>
            <div class=\"value\">{{ is_array($enrollment) ? ($enrollment['studentId'] ?? '-') : (is_object($enrollment) ? ($enrollment->studentId ?? '-') : '-') }}</div>
        </div>

        <div class=\"detail\">            <div class="label">Full Course</div>
            <div class="value">{{ ((is_array($enrollment) ? ($enrollment['isFullCourse'] ?? false) : (is_object($enrollment) ? ($enrollment->isFullCourse ?? false) : false))) ? 'Yes' : 'No' }}</div>
        </div>

        @if ($enrollment['isFullCourse'] && !empty($enrollment['courseId']))
            <div class="detail">
                <div class="label">Course ID</div>
                <div class="value">{{ $enrollment['courseId'] }}</div>
            </div>
        @endif

        @if (!empty($enrollment['subjectIds']))
            <div class="detail">
                <div class="label">Subject IDs</div>
                <div class="value">{{ implode(', ', $enrollment['subjectIds']) }}</div>
            </div>
        @endif
    </main>
</body>
</html>
