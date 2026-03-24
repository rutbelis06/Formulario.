<?php

    $errors = [];
    $name = $lastname = $direction = $phone = $email = "";

    if($_SERVER["REQUEST_METHOD"] == "POST") {
        function cleanData($clean) {
            return htmlspecialchars(trim($clean), ENT_QUOTES, 'UTF-8');
        }

        $name = cleanData($_POST["name"] ?? "");
        $lastname = cleanData($_POST["lastname"] ?? "");
        $direction = cleanData($_POST["direction"] ?? "");
        $phone = cleanData($_POST["phone"] ?? "");
        $email = cleanData($_POST["email"] ?? "");

        $patternName = "/^[\p{L}\s]+$/u";

        if (!preg_match($patternName, $name)) {
            $errors[] = "El nombre solo puede contener letras";
        }

        if (!preg_match($patternName, $lastname)) {
            $errors[] = "El apellido solo puede contener letras";
        }
        
        if (strlen($direction) < 5) {
            $errors[] = "Direccion invalida, minimo 5 caracteres";
        }

        $patternPhone = "/^[0-9+\-]+$/";

        if (!preg_match($patternPhone, $phone) ) {
            $errors[] = "El telefono solo puede usar numeros y (+ -)";
        }
        
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "El formato del correo es invalido.";
        }
    }
    
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>formulario</title>
        <style>
            body {
                    font-family: Arial, sans-serif;
                    background-color: #f4f4f9;
                    display: flex;
                    flex-direction: column;
                    align-items: center;
                    padding: 40px;
                }
            form {
                background: white;
                padding: 25px;
                border-radius: 8px;
                width: 350px;
            }

            h2 {
                color: #333;
            }

            label {
                display: block;
                margin-bottom: 5px;
                color: #555;
            }

            input {
                width: 100%;
                padding: 8px;
                margin-bottom: 15px;
                border: 1px solid #ccc;
                border-radius: 4px;
                box-sizing: border-box; 
            }

            button {
                width: 100%;
                padding: 10px;
                background-color: #007bff;
                color: white;
                border: none;
                border-radius: 4px;
                font-size: 16px;
            }

            button:hover {
                background-color: #0056b3;
            }

            .resultado {
                margin-top: 20px;
                background: white;
                padding: 20px;
                border-radius: 8px;
                width: 350px;
            }
        </style>
    </head>
    <body>
        <h2>Formulario</h2>

        <form method="post">
            <label for="name">Nombre</label>
            <input type="text" name="name" id="name" required> <br><br>

            <label for="lastname">Apellido</label>
            <input type="text" name="lastname" id="lastname" required> <br><br>

            <label for="direction">Direccion</label>
            <input type="text" name="direction" id="direction" required> <br><br>

            <label for="phone">Telefono</label>
            <input type="text" name="phone" id="phone" required> <br><br>

            <label for="email">Correo</label>
            <input type="text" name="email" id="email" required> <br><br>

            <button type="submit">Mostrar</button>
        </form>
        

<?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        echo "<div class='resultado'>";
        if (empty($errors)) {
            echo "<h3>Datos recibidos correctamente:</h3>";
            echo "<ul>";
            echo "<li><strong>Nombre:</strong> $name</li>";
            echo "<li><strong>Apellido:</strong> $lastname</li>";
            echo "<li><strong>Dirección:</strong> $direction</li>";
            echo "<li><strong>Teléfono:</strong> $phone</li>";
            echo "<li><strong>Correo:</strong> $email</li>";
            echo "</ul>";
        } else {
            echo "<h3 style='color: red;'>Errores en el formulario:</h3>";
            echo "<ul>";
            foreach ($errors as $error) {
                echo "<li style='color: red;'>$error</li>";
            }
            echo "</ul>";
        }
        echo "</div>";
    }
?>
</body>
</html>