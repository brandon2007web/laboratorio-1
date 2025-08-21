<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Calculadora Matemática</title>
  <style>
    form {
      display: flex;
      flex-direction: column;
      max-width: 320px;
      margin: 20px auto;
      gap: 10px;
    }
    input, select {
      padding: 6px;
      font-size: 1em;
    }
    input[type="submit"] {
      padding: 10px;
      cursor: pointer;
    }
    label {
      display: block;
      margin-top: 10px;
    }
  </style>
</head>
<body>
  <h2 style="text-align:center;">Calculadora Matemática</h2>

  <form action="resultadoa.php" method="post">
    <label for="operacion">Seleccione operación:</label>
    <select id="operacion" name="operacion" required onchange="mostrarCampos()">
      <option value="">--Elige una opción--</option>
      <option value="cuadratica">Ecuación cuadrática (Bhaskara)</option>
      <option value="raiz">Raíz cuadrada</option>
      <option value="potencia">Potencia</option>
    </select>

    <div id="campos"></div>

    <input type="submit" value="Calcular" name="enviar">
  </form>

  <script>
    function mostrarCampos() {
      const operacion = document.getElementById("operacion").value;
      const campos = document.getElementById("campos");
      campos.innerHTML = "";

      if (operacion === "cuadratica") {
        campos.innerHTML = 
          "<label>Coeficiente a:</label><input type='text' name='a' required>" +
          "<label>Coeficiente b:</label><input type='text' name='b' required>" +
          "<label>Coeficiente c:</label><input type='text' name='c' required>";
      } else if (operacion === "raiz") {
        campos.innerHTML = 
          "<label>Número:</label><input type='text' name='numero' required>";
      } else if (operacion === "potencia") {
        campos.innerHTML = 
          "<label>Base:</label><input type='text' name='base' required>" +
          "<label>Exponente:</label><input type='text' name='exponente' required>";
      }
    }
  </script>
</body>
</html>
