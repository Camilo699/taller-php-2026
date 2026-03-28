<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Operaciones con Conjuntos</title>
  <link rel="stylesheet" href="estilo.css">
</head>
<body>

  <div class="topbar">
    <span class="logo">Operaciones con Conjuntos</span>
    <a href="index.php" class="back">← Volver</a>
  </div>

  <div class="contenedor">
    <p class="page-title">Operaciones con Conjuntos</p>
    <p class="page-sub">Calcula la unión, intersección y diferencia de dos conjuntos</p>

    <?php
    class Conjuntos {
      private $a;
      private $b;

      public function __construct($a, $b) {
        $this->a = array_unique($a);
        $this->b = array_unique($b);
      }

      public function union() {
        return array_unique(array_merge($this->a, $this->b));
      }

      public function interseccion() {
        return array_values(array_intersect($this->a, $this->b));
      }

      public function diferenciaAB() {
        return array_values(array_diff($this->a, $this->b));
      }

      public function diferenciaBA() {
        return array_values(array_diff($this->b, $this->a));
      }
    }
    ?>

    <div class="card">
      <form method="POST">
        <label>Conjunto A (separa los números con comas)</label>
        <input type="text" name="conjuntoA"
               value="<?php echo isset($_POST['conjuntoA']) ? htmlspecialchars($_POST['conjuntoA']) : ''; ?>"
               placeholder="Ej: 1, 2, 3, 4, 5">

        <label>Conjunto B (separa los números con comas)</label>
        <input type="text" name="conjuntoB"
               value="<?php echo isset($_POST['conjuntoB']) ? htmlspecialchars($_POST['conjuntoB']) : ''; ?>"
               placeholder="Ej: 3, 4, 5, 6, 7">

        <button type="submit" class="btn">CALCULAR</button>
      </form>
    </div>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['conjuntoA']) && isset($_POST['conjuntoB'])) {
      $a = array_map('intval', explode(',', $_POST['conjuntoA']));
      $b = array_map('intval', explode(',', $_POST['conjuntoB']));

      $conj = new Conjuntos($a, $b);

      $union        = $conj->union();
      $interseccion = $conj->interseccion();
      $difAB        = $conj->diferenciaAB();
      $difBA        = $conj->diferenciaBA();

      sort($union);
      sort($interseccion);
      sort($difAB);
      sort($difBA);

      echo "
      <div class='resultado'>
        <div class='etiqueta'>Resultados</div>
        <div class='serie'>
          <strong>A =</strong> { " . implode(', ', $a) . " }<br>
          <strong>B =</strong> { " . implode(', ', $b) . " }<br><br>
          <strong>Unión (A ∪ B):</strong> { " . implode(', ', $union) . " }<br>
          <strong>Intersección (A ∩ B):</strong> { " . (count($interseccion) > 0 ? implode(', ', $interseccion) : '∅') . " }<br>
          <strong>Diferencia (A - B):</strong> { " . (count($difAB) > 0 ? implode(', ', $difAB) : '∅') . " }<br>
          <strong>Diferencia (B - A):</strong> { " . (count($difBA) > 0 ? implode(', ', $difBA) : '∅') . " }
        </div>
      </div>";
    }
    ?>

  </div>

</body>
</html>