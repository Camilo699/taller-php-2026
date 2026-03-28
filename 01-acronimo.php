<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Conversor de Acrónimos</title>
  <link rel="stylesheet" href="estilo.css">
</head>
<body>

  <div class="topbar">
    <span class="logo">Conversor de Acrónimos</span>
    <a href="index.php" class="back">← Volver</a>
  </div>

  <div class="contenedor">
    <p class="page-title">Conversor de Acrónimos</p>
    <p class="page-sub">Convierte una frase larga en su acrónimo</p>

    <?php
    class Acronimo {
      private $frase;

      public function __construct($frase) {
        $this->frase = $frase;
      }

      public function convertir() {
        $limpia = preg_replace('/[^a-zA-ZáéíóúÁÉÍÓÚüÜñÑ\s\-]/', '', $this->frase);
        $palabras = preg_split('/[\s\-]+/', $limpia);
        $acronimo = '';
        foreach ($palabras as $palabra) {
          if (!empty($palabra)) {
            $acronimo .= strtoupper($palabra[0]);
          }
        }
        return $acronimo;
      }
    }
    ?>

    <div class="card">
      <label>Ingresa la frase</label>
      <form method="POST">
        <input type="text" name="frase"
               value="<?php echo isset($_POST['frase']) ? htmlspecialchars($_POST['frase']) : ''; ?>"
               placeholder="Ej: Portable Network Graphics">
        <button type="submit" class="btn">CONVERTIR</button>
      </form>
    </div>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['frase'])) {
      $acronimo = new Acronimo($_POST['frase']);
      $resultado = $acronimo->convertir();
      echo "
      <div class='resultado'>
        <div class='etiqueta'>Acrónimo generado</div>
        <div class='valor'>" . $resultado . "</div>
      </div>";
    }
    ?>

  </div>

</body>
</html>
