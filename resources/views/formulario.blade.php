<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario de Contacto</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 2rem;
        }
        label {
            display: block;
            margin-top: 1rem;
        }
        input, textarea {
            width: 100%;
            padding: 0.5rem;
            margin-top: 0.3rem;
        }
        button {
            margin-top: 1.5rem;
            padding: 0.7rem 1.5rem;
        }
    </style>
</head>
<body>
    <h1>Formulario de Contacto</h1>

    <form action="{{}}" method="POST">
        @csrf

        <label for="titulo">Título</label>
        <input type="text" name="titulo" id="titulo" required>

        <label for="nombre">Nombre</label>
        <input type="text" name="nombre" id="nombre" required>

        <label for="correo">Correo electrónico</label>
        <input type="email" name="correo" id="correo" required>

        <label for="mensaje">Mensaje</label>
        <textarea name="mensaje" id="mensaje" rows="5" required></textarea>

        <button type="submit">Enviar</button>
    </form>
</body>
</html>
