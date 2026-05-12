<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Management</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f5f5f5; padding: 20px; }
        main { max-width: 1000px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        h1 { color: #333; margin-bottom: 20px; }
        .btn-group { display: flex; gap: 10px; flex-wrap: wrap; }
        a { display: inline-block; padding: 10px 20px; background: #0969da; color: white; text-decoration: none; border-radius: 4px; }
        a:hover { background: #0860ca; }
    </style>
</head>
<body>
    <main>
        <h1>School Management</h1>
        <div class="btn-group">
            <a href="/students">Students</a>
            <a href="/courses">Courses</a>
            <a href="/teachers">Teachers</a>
            <a href="/subjects">Subjects</a>
            <a href="/enrollments">Enrollments</a>
        </div>
    </main>
</body>
</html>