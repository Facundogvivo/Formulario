<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <link rel="Shortcut Icon" type="image/x-icon" href="images/logoFacundo.ico" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Formulario de Registro</title>
  <link rel="stylesheet" href="css/styles.css">
  <script src="js/app.js" defer></script>
</head>

<body>
  <div class="container">
    <h2>Formulario de Registro</h2>
    <form id="registro" action="php/main.php" method="post">
      <label for="txt_nombre">Nombre:</label>
      <input type="text" id="txt_nombre" name="txt_nombre" required>

      <label for="txt_email">Correo Electrónico:</label>
      <input type="email" id="txt_email" name="txt_email" required>

      <button type="submit">Registrar</button>
    </form>
    <h2>Datos Registrados</h2>
    <table>
      <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Correo Electrónico</th>
      </tr>
      <?php
      include ("php/conexion.php");
      $sql = "SELECT * FROM table_formulario";
      $resultado = mysqli_query($conexion, $sql);
      while ($columna = mysqli_fetch_array($resultado)) {
        ?>
        <tr>
          <td><?php echo $columna['id']; ?></td>
          <td><?php echo $columna['Nombre']; ?></td>
          <td><?php echo $columna['Email']; ?></td>
        </tr>
        <?php
      }
      ?>
    </table>
  </div>
</body>

</html>