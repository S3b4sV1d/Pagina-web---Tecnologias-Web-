<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo mensaje de contacto</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f6f8; padding: 30px;">
    <div style="max-width: 650px; margin: auto; background: #ffffff; padding: 30px; border-radius: 10px;">
        <h2 style="color: #111827;">Nuevo mensaje desde Trux-up</h2>

        <p><strong>Nombre:</strong> {{ $data['nombre'] }}</p>
        <p><strong>Email:</strong> {{ $data['email'] }}</p>
        <p><strong>Teléfono:</strong> {{ $data['telefono'] ?? 'No proporcionado' }}</p>
        <p><strong>Asunto:</strong> {{ $data['asunto'] }}</p>

        <hr style="border: none; border-top: 1px solid #e5e7eb; margin: 25px 0;">

        <h3 style="color: #111827;">Mensaje</h3>

        <p style="white-space: pre-line; color: #374151;">
            {{ $data['mensaje'] }}
        </p>

        <hr style="border: none; border-top: 1px solid #e5e7eb; margin: 25px 0;">

        <p style="font-size: 13px; color: #6b7280;">
            Este mensaje fue enviado desde el formulario de contacto de Trux-up.
        </p>
    </div>
</body>
</html>