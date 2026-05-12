<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Enrollment</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f5f5f5; padding: 20px; }
        main { max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        h1 { color: #333; margin-bottom: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #333; }
        input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px; }
        input:focus { outline: none; border-color: #0969da; box-shadow: 0 0 5px rgba(9,105,218,0.3); }
        select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px; }
        select:focus { outline: none; border-color: #0969da; box-shadow: 0 0 5px rgba(9,105,218,0.3); }
        .btn { display: inline-block; padding: 10px 20px; background: #0969da; color: white; text-decoration: none; border-radius: 4px; border: none; cursor: pointer; }
        .btn:hover { background: #0860ca; }
        .btn-secondary { background: #6c757d; margin-left: 10px; }
        .btn-secondary:hover { background: #5a6268; }
        .error { color: #dc3545; font-size: 12px; margin-top: 5px; }
        .errors { background: #f8d7da; color: #721c24; padding: 15px; border-radius: 4px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <main>
        <h1>Add Enrollment</h1>
        <a href="/enrollments" class="btn">Back</a>

        @if ($errors->any())
            <div class="errors">
                <ul style="margin: 0;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="/enrollments">
            @csrf
            
            <div class="form-group">
                <label for="id">ID</label>
                <input type="text" id="id" name="id" value="{{ old('id') }}" required>
                @error('id') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="academicYear">Academic Year</label>
                <input type="text" id="academicYear" name="academicYear" value="{{ old('academicYear') }}" required>
                @error('academicYear') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="academicYearEnd">Academic Year End</label>
                <input type="text" id="academicYearEnd" name="academicYearEnd" value="{{ old('academicYearEnd') }}" required>
                @error('academicYearEnd') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="studentId">Student ID</label>
                <input type="text" id="studentId" name="studentId" value="{{ old('studentId') }}" required>
                @error('studentId') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="isFullCourse">Full Course</label>
                <select id="isFullCourse" name="isFullCourse" required>
                    <option value="">Select...</option>
                    <option value="1" @if (old('isFullCourse') == '1') selected @endif>Yes</option>
                    <option value="0" @if (old('isFullCourse') == '0') selected @endif>No</option>
                </select>
                @error('isFullCourse') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div>
                <button type="submit" class="btn">Create</button>
                <a href="/enrollments" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </main>
</body>
</html>
