<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Estadística Básica</title>
  <link rel="stylesheet" href="estilo.css">
</head>
<body>

  <div class="topbar">
    <span class="logo">Estadística Básica</span>
    <a href="index.php" class="back">← Volver</a>
  </div>

  <div class="contenedor">
    <p class="page-title">Estadística Básica</p>
    <p class="page-sub">Calcula el promedio, la mediana y la moda de una serie de números</p>

    <?php
    class Estadistica {
      private $numeros;

      public function __construct($numeros) {
        $this->numeros = $numeros;
      }

      public function promedio() {
        return array_sum($this->numeros) / count($this->numeros);
      }

      public function mediana() {
        $arr = $this->numeros;
        sort($arr);
        $n = count($arr);
        $mitad = intval($n / 2);
        if ($n % 2 === 0) {
          return ($arr[$mitad - 1] + $arr[$mitad]) / 2;
        }
        return $arr[$mitad];
      }

      public function moda() {
        $frecuencia = [];
        foreach ($this->numeros as $num) {
          $key = (string)$num;
          if (!isset($frecuencia[$key])) {
            $frecuencia[$key] = 0;
          }
          $frecuencia[$key]++;
        }
        $maxFrecuencia = max($frecuencia);
        $modas = [];
        foreach ($frecuencia as $num => $freq) {
          if ($freq === $maxFrecuencia) {
            $modas[] = $num;
          }
        }
        return $modas;
      }
    }
    ?>

    <div class="card">
      <form method="POST">
        <label>¿Cuántos números vas a ingresar?</label>
        <input type="number" name="cantidad" min="2" max="50"
               value="<?php echo isset($_POST['cantidad']) ? htmlspecialchars($_POST['cantidad']) : ''; ?>"
               placeholder="Ej: 5">

        <?php
        if (isset($_POST['cantidad']) && $_POST['cantidad'] > 0) {
          $cantidad = intval($_POST['cantidad']);
          echo "<label>Ingresa los números</label>";
          for ($i = 0; $i < $cantidad; $i++) {
            $val = isset($_POST['nums'][$i]) ? htmlspecialchars($_POST['nums'][$i]) : '';
            echo "<input type='number' step='any' name='nums[]' 
                         value='$val' placeholder='Número " . ($i + 1) . "'>";
          }
        }
        ?>

        <button type="submit" class="btn">CALCULAR</button>
      </form>
    </div>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nums'])) {
      $nums = array_map('floatval', $_POST['nums']);
      $nums = array_filter($nums, function($n) { return $n !== ''; });

      if (count($nums) > 0) {
        $est = new Estadistica(array_values($nums));
        $promedio = $est->promedio();
        $mediana = $est->mediana();
        $moda = $est->moda();

        echo "<div class='resultado'>
          <div class='etiqueta'>Resultados</div>
          <div class='serie'>
            <strong>Promedio:</strong> " . round($promedio, 2) . "<br>
            <strong>Mediana:</strong> " . round($mediana, 2) . "<br>
            <strong>Moda:</strong> " . implode(', ', $moda) . "
          </div>
        </div>";
      }
    }
    ?>

  </div>

</body>
</html>