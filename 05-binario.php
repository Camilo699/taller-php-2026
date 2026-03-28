<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Conversor a Binario</title>
  <link rel="stylesheet" href="estilo.css">
</head>
<body>

  <div class="topbar">
    <span class="logo">Conversor a Binario</span>
    <a href="index.php" class="back">← Volver</a>
  </div>

  <div class="contenedor">
    <p class="page-title">Conversor a Binario</p>
    <p class="page-sub">Convierte un número entero a su representación en binario</p>

    <?php
    class Binario {
      private $numero;

      public function __construct($numero) {
        $this->numero = $numero;
      }

      public function convertir() {
        if ($this->numero === 0) return '0';
        $num = abs($this->numero);
        $resultado = '';
        $pasos = [];
        while ($num > 0) {
          $residuo = $num % 2;
          $resultado = $residuo . $resultado;
          $pasos[] = $num . ' ÷ 2 = ' . intval($num / 2) . ' residuo ' . $residuo;
          $num = intval($num / 2);
        }
        return [
          'binario' => ($this->numero < 0 ? '-' : '') . $resultado,
          'pasos'   => $pasos
        ];
      }
    }
    ?>

    <div class="card">
      <form method="POST">
        <label>Ingresa el número entero</label>
        <input type="number" name="numero"
               value="<?php echo isset($_POST['numero']) ? htmlspecialchars($_POST['numero']) : ''; ?>"
               placeholder="Ej: 42">

        <button type="submit" class="btn">CONVERTIR</button>
      </form>
    </div>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['numero'])) {
      $num = intval($_POST['numero']);
      $bin = new Binario($num);
      $resultado = $bin->convertir();

      echo "
      <div class='resultado'>
        <div class='etiqueta'>Resultado</div>
        <div class='valor'>" . $resultado['binario'] . "</div>
        <div class='serie' style='margin-top:16px'>
          <strong>Pasos:</strong><br>";
          foreach ($resultado['pasos'] as $paso) {
            echo $paso . "<br>";
          }
      echo "
        </div>
      </div>";
    }
    ?>

  </div>

</body>
</html>