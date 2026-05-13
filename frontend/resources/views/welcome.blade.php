<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Management</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: "Segoe UI", system-ui, Arial, sans-serif; background: #f3f4f6; min-height: 100vh; }
        header { background: #fff; border-bottom: 1px solid #e5e7eb; padding: 0 24px; height: 60px; display: flex; align-items: center; justify-content: space-between; }
        .header-brand { display: flex; align-items: center; gap: 10px; font-size: 18px; font-weight: 700; color: #111827; text-decoration: none; }
        .header-right { display: flex; align-items: center; gap: 16px; }
        .user-info { font-size: 14px; color: #6b7280; }
        .btn-logout { padding: 7px 16px; background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 7px; font-size: 13px; color: #374151; cursor: pointer; transition: background .12s; }
        .btn-logout:hover { background: #f3f4f6; }
        main { max-width: 960px; margin: 44px auto; padding: 0 24px; }
        h2 { font-size: 22px; font-weight: 700; color: #111827; margin-bottom: 4px; }
        .subtitle { color: #6b7280; font-size: 14px; margin-bottom: 28px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(170px, 1fr)); gap: 16px; }
        .card { background: #fff; border: 1px solid #e5e7eb; border-radius: 12px; padding: 28px 16px; text-align: center; text-decoration: none; color: #374151; transition: box-shadow .15s, border-color .15s, transform .15s; display: block; }
        .card:hover { box-shadow: 0 6px 20px rgba(79,70,229,.12); border-color: #4f46e5; transform: translateY(-2px); }
        .card-icon { font-size: 34px; margin-bottom: 10px; }
        .card-label { font-size: 15px; font-weight: 600; }
        .alert { padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; }
        .alert-success { background: #f0fdf4; color: #166534; border: 1px solid #bbf7d0; }
    </style>
</head>
<body>
    <header>
        <a href="/" class="header-brand">School Management</a>
        <div class="header-right">
            @if (session("auth.user.name"))
                <span class="user-info">{{ session("auth.user.name") }}</span>
            @endif
            <form method="POST" action="{{ route("logout") }}" style="margin:0">
                @csrf
                <button type="submit" class="btn-logout">Cerrar sesion</button>
            </form>
        </div>
    </header>

    <main>
        <h2>Panel de administracion</h2>
        <p class="subtitle">Gestiona los recursos del centro educativo</p>

        @if (session("success"))
            <div class="alert alert-success">{{ session("success") }}</div>
        @endif

        <div class="grid">
            <a href="/students" class="card">
                <div class="card-icon">&#128105;&#8205;&#127891;</div>
                <div class="card-label">Estudiantes</div>
            </a>
            <a href="/courses" class="card">
                <div class="card-icon">&#128218;</div>
                <div class="card-label">Cursos</div>
            </a>
            <a href="/teachers" class="card">
                <div class="card-icon">&#128104;&#8205;&#127979;</div>
                <div class="card-label">Profesores</div>
            </a>
            <a href="/subjects" class="card">
                <div class="card-icon">&#128208;</div>
                <div class="card-label">Asignaturas</div>
            </a>
            <a href="/enrollments" class="card">
                <div class="card-icon">&#128203;</div>
                <div class="card-label">Matriculas</div>
            </a>
        </div>
    </main>
</body>
</html>
