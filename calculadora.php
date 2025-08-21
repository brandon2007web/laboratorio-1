<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title> Calculadora Web</title>
  <style>
    form {
      display: flex;
      flex-direction: column;
      max-width: 300px;
      margin: 20px auto;
      gap: 10px;
    }
    input[type="text"] {
      padding: 5px;
      font-size: 1em;
    }
    input[type="submit"] {
      padding: 10px;
      font-size: 1em;
      cursor: pointer;
    }
  </style>
</head>
<body>
  <form action="resultado.php" method="post">
    <label for="numero1">Número 1:</label>
    <input type="text" id="numero1" name="numero1">

    <label for="numero2">Número 2:</label>
    <input type="text" id="numero2" name="numero2">

    <input type="submit" value="Calcular" name="envio">
  </form>
</body>
</html>
