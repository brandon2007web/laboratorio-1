<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Calculadora de Áreas</title>
  <style>
    form {
      display: flex;
      flex-direction: column;
      max-width: 300px;
      margin: 20px auto;
      gap: 10px;
    }
    input, select {
      padding: 5px;
      font-size: 1em;
    }
    input[type="submit"] {
      padding: 10px;
      font-size: 1em;
      cursor: pointer;
    }
    input[type="text"] {
  display: block;   /* Hace que cada input ocupe toda la línea */
  margin: 5px 0;    /* Margen arriba y abajo */
  padding: 5px;     /* Opcional: espacio interno */
}

  </style>
</head>
<body>
  <form action="resultadosf.php" method="post">
    <label for="figura">Seleccione una figura:</label>
    <select id="figura" name="figura" required onchange="mostrarCampos()">
      <option value="">--Elige una opción--</option>
      <option value="rectangulo">Rectángulo</option>
      <option value="cuadrado">Cuadrado</option>
      <option value="triangulo">Triángulo</option>
      <option value="circulo">Círculo</option>
    </select>

    <div id="campos"></div>

    <input type="submit" value="Calcular Área" name="enviar">
  </form>

  <script>
  function mostrarCampos() {
    const figura = document.getElementById("figura").value;
    const campos = document.getElementById("campos");
    campos.innerHTML = "";

    if (figura === "rectangulo") {
      campos.innerHTML = "<label>Base:</label><input type='text' name='base' required>" +
                         "<label>Altura:</label><input type='text' name='altura' required>";
    } else if (figura === "cuadrado") {
      campos.innerHTML = "<label>Lado:</label><input type='text' name='lado' required>";
    } else if (figura === "triangulo") {
      campos.innerHTML = "<label>Base:</label><input type='text' name='base' required>" +
                         "<label>Altura:</label><input type='text' name='altura' required>";
    } else if (figura === "circulo") {
      campos.innerHTML = "<label>Radio:</label><input type='text' name='radio' required>";
    }
  }
</script>

</body>
</html>
