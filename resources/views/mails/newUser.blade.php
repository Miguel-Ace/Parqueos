<!DOCTYPE html>

<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Bienvenido</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f6f8; font-family: Arial, Helvetica, sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4f6f8; padding:20px 0;">
    <tr>
        <td align="center">
            <table width="600" cellpadding="0" cellspacing="0" style="background-color:#ffffff; border-radius:6px; overflow:hidden;">

            <!-- Header -->
            <tr>
                <td style="background-color:#2563eb; padding:20px; text-align:center;">
                    <h1 style="color:#ffffff; margin:0; font-size:24px;">
                        ¡Bienvenido(a)!
                    </h1>
                </td>
            </tr>

            <!-- Body -->
            <tr>
                <td style="padding:30px; color:#333333; font-size:15px; line-height:1.6;">
                    <p style="margin-top:0;">
                        Hola <strong>{{ $data['name'] }}</strong>,
                    </p>

                    <p>
                        Tu cuenta ha sido creada exitosamente. A continuación encontrarás tus credenciales de acceso:
                    </p>

                    <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f9fafb; border:1px solid #e5e7eb; border-radius:4px; margin:20px 0;">
                        <tr>
                            <td style="padding:15px;">
                                <p style="margin:0 0 8px 0;">
                                    <strong>Correo:</strong> {{ $data['email'] }}
                                </p>
                                <p style="margin:0;">
                                    <strong>Contraseña:</strong> 12345678
                                </p>
                            </td>
                        </tr>
                    </table>

                    <p>
                        Te recomendamos cambiar tu contraseña una vez que ingreses a la plataforma.
                    </p>

                    <!-- Button -->
                    <table cellpadding="0" cellspacing="0" style="margin:30px auto;">
                        <tr>
                            <td align="center">
                                <a href="http://127.0.0.1:8000/dashboard"
                                   style="background-color:#2563eb; color:#ffffff; text-decoration:none; padding:12px 28px; border-radius:4px; font-weight:bold; display:inline-block;">
                                    Ir a la aplicación
                                </a>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </td>
</tr>
```

</table>

</body>
</html>
