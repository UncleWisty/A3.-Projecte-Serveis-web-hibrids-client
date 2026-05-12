<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OAuth Login</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f5f5f5; padding: 20px; }
        main { max-width: 560px; margin: 40px auto; background: white; padding: 28px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        h1 { color: #222; margin-bottom: 12px; }
        p { color: #555; margin-bottom: 18px; }
        label { display: block; margin: 12px 0 6px; font-weight: 600; }
        input { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; }
        button { margin-top: 16px; width: 100%; padding: 11px; background: #0969da; color: white; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background: #085ec3; }
        .alert { margin-bottom: 12px; padding: 10px; border-radius: 4px; }
        .alert-danger { background: #fde8e8; color: #8a1c1c; border: 1px solid #f5b5b5; }
        .alert-success { background: #e8f6ec; color: #1f6d3d; border: 1px solid #bde5ca; }
        .muted { margin-top: 10px; font-size: 14px; color: #666; }
    </style>
</head>
<body>
    <main>
        <h1>OAuth Login</h1>
        <p>Introduce credenciales OAuth para acceder a Students, Courses, Teachers, Subjects y Enrollments.</p>

        @if ($errors->has('oauth'))
            <div class="alert alert-danger">{{ $errors->first('oauth') }}</div>
        @endif

        @if (session('warning'))
            <div class="alert alert-danger">{{ session('warning') }}</div>
        @endif

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('oauth.login.store') }}">
            @csrf
            <label for="client_id">Client ID</label>
            <input id="client_id" name="client_id" type="text" value="{{ old('client_id', $clientId ?? '') }}" required>

            <label for="client_secret">Client Secret</label>
            <input id="client_secret" name="client_secret" type="text" value="{{ old('client_secret', $clientSecret ?? '') }}" required>

            <button type="submit">Entrar</button>
        </form>

        <p class="muted">Credenciales por defecto en Docker: school-spa-client / school-spa-secret</p>
    </main>
</body>
</html>
