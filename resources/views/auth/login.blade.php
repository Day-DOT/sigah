<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIGAH Login</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">

    <div class="bg-white p-8 rounded-2xl shadow-xl w-96">

        <h1 class="text-3xl font-bold text-center mb-6 text-blue-600">
            SIGAH
        </h1>

        <form method="POST" action="{{ route('login') }}">

            @csrf

            <div class="mb-4">

                <label class="block mb-2">
                    Correo
                </label>

                <input
                    type="email"
                    name="email"
                    class="w-full border rounded-lg p-3"
                    required
                >
            </div>

            <div class="mb-6">

                <label class="block mb-2">
                    Contraseña
                </label>

                <input
                    type="password"
                    name="password"
                    class="w-full border rounded-lg p-3"
                    required
                >
            </div>

            <button
                class="w-full bg-blue-600 text-white p-3 rounded-lg hover:bg-blue-700"
            >
                Iniciar Sesión
            </button>

        </form>

    </div>

</body>
</html>