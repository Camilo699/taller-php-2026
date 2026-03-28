<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Fibonacci y Factorial</title>
  <link rel="stylesheet" href="estilo.css">
</head>
<body>

  <div class="topbar">
    <span class="logo">Fibonacci y Factorial</span>
    <a href="index.php" class="back">← Volver</a>
  </div>

  <div class="contenedor">
    <p class="page-title">Fibonacci y Factorial</p>
    <p class="page-sub">Genera la serie de Fibonacci o el factorial de un número</p>

    <?php
    class Matematica {
      private $numero;

      public function __construct($numero) {
        $this->numero = $numero;
      }

      public function fibonacci() {
        $serie = [];
        $a = 0;
        $b = 1;
        for ($i = 0; $i <= $this->numero; $i++) {
          $serie[] = $a;
          $temp = $a + $b;
          $a = $b;
          $b = $temp;
        }
        return $serie;
      }

      public function factorial() {
        $serie = [];
        $resultado = 1;
        for ($i = 1; $i <= $this->numero; $i++) {
          $resultado *= $i;
          $serie[] = $i . "! = " . $resultado;
        }
        return $serie;
      }
    }
    ?>

    <div class="card">
      <form method="POST">
        <label>Ingresa el número</label>
        <input type="number" name="numero" min="0" max="20"
               value="<?php echo isset($_POST['numero']) ? htmlspecialchars($_POST['numero']) : ''; ?>"
               placeholder="Ej: 10">

        <label>Selecciona la operación</label>
        <select name="operacion">
          <option value="fibonacci" <?php echo (isset($_POST['operacion']) && $_POST['operacion'] == 'fibonacci') ? 'selected' : ''; ?>>
            Sucesión de Fibonacci
          </option>
          <option value="factorial" <?php echo (isset($_POST['operacion']) && $_POST['operacion'] == 'factorial') ? 'selected' : ''; ?>>
            Factorial
          </option>
        </select>

        <button type="submit" class="btn">CALCULAR</button>
      </form>
    </div>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['numero'])) {
      $num = intval($_POST['numero']);
      $op = $_POST['operacion'];
      $mat = new Matematica($num);

      echo "<div class='resultado'>";
      if ($op === 'fibonacci') {
        $serie = $mat->fibonacci();
        echo "<div class='etiqueta'>Sucesión de Fibonacci hasta F($num)</div>";
        echo "<div class='serie'>" . implode(' → ', $serie) . "</div>";
      } else {
        if ($num == 0) {
          echo "<div class='etiqueta'>Factorial de 0</div>";
          echo "<div class='valor'>0! = 1</div>";
        } else {
          $serie = $mat->factorial();
          echo "<div class='etiqueta'>Factorial de $num</div>";
          echo "<div class='serie'>" . implode('<br>', $serie) . "</div>";
        }
      }
      echo "</div>";
    }
    ?>

  </div>

</body>
</html>