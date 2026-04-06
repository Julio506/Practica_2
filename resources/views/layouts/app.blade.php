<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mini Perfil de Usuario</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f4f7f6; margin: 0; display: flex; flex-direction: column; min-height: 100vh; }
        header { background: #2c3e50; color: white; text-align: center; padding: 1rem; shadow: 0 2px 5px rgba(0,0,0,0.1); }
        main { flex: 1; display: flex; justify-content: center; align-items: center; padding: 20px; }
        .card { background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 100%; max-width: 400px; }
        footer { background: #ececec; text-align: center; padding: 10px; font-size: 0.9rem; color: #666; }
        input, select, button { width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        button { background: #3498db; color: white; border: none; cursor: pointer; transition: 0.3s; margin-top: 15px; }
        button:hover { background: #2980b9; }
        .error { color: red; font-size: 0.8rem; }
    </style>
</head>
<body>
    <header>
        <h1>Aplicación Laravel</h1> 
    </header>

    <main>
        <div class="card">
            @yield('contenido') 
        </div>
    </main>

    <footer>
        <p>Práctica Laravel - 2026</p> 
    </footer>
</body>
</html>