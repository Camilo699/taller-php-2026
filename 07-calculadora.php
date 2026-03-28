<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Calculadora</title>
  <link rel="stylesheet" href="estilo.css">
  <style>
    .teclado {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 10px;
      margin-top: 16px;
    }
    .tecla {
      background: #f8f8fb;
      border: 1px solid #d0d0e0;
      border-radius: 7px;
      padding: 16px;
      font-size: 16px;
      font-weight: bold;
      cursor: pointer;
      text-align: center;
      transition: background 0.2s;
    }
    .tecla:hover { background: #e8e8f0; }
    .tecla-op { background: #1a1a2e; color: #fff; }
    .tecla-op:hover { background: #2d2d4e; }
    .tecla-igual { background: #3b6d11; color: #fff; grid-column: span 2; }
    .tecla-igual:hover { background: #27500a; }
    .tecla-clear { background: #a32d2d; color: #fff; }
    .tecla-clear:hover { background: #791f1f; }
    .pantalla {
      background: #1a1a2e;
      color: #fff;
      border-radius: 10px;
      padding: 20px;
      text-align: right;
      margin-bottom: 16px;
    }
    .pantalla-expr {
      font-size: 14px;
      color: #a0a0c0;
      min-height: 20px;
      margin-bottom: 8px;
    }
    .pantalla-num {
      font-size: 36px;
      font-weight: bold;
      word-break: break-all;
    }
    .historial {
      background: #fff;
      border: 1px solid #e0e0e0;
      border-radius: 10px;
      padding: 20px;
      margin-top: 16px;
      max-height: 200px;
      overflow-y: auto;
    }
    .historial-titulo {
      font-size: 12px;
      font-weight: bold;
      color: #555;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      margin-bottom: 12px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .historial-item {
      font-size: 14px;
      color: #333;
      padding: 6px 0;
      border-bottom: 1px solid #f0f0f0;
    }
    .historial-item:last-child { border-bottom: none; }
    .btn-borrar {
      background: #a32d2d;
      color: #fff;
      border: none;
      border-radius: 5px;
      padding: 4px 10px;
      font-size: 11px;
      cursor: pointer;
    }
    .btn-borrar:hover { background: #791f1f; }
  </style>
</head>
<body>

  <div class="topbar">
    <span class="logo">Calculadora</span>
    <a href="index.php" class="back">← Volver</a>
  </div>

  <div class="contenedor">
    <p class="page-title">Calculadora</p>
    <p class="page-sub">Operaciones básicas con historial</p>

    <?php
    class Calculadora {
      public function calcular($num1, $operador, $num2) {
        switch ($operador) {
          case '+': return $num1 + $num2;
          case '-': return $num1 - $num2;
          case '*': return $num1 * $num2;
          case '/':
            if ($num2 == 0) return 'Error: división por cero';
            return $num1 / $num2;
          case '%': return $num1 * $num2 / 100;
          default:  return 'Operación no válida';
        }
      }
    }

    session_start();
    if (!isset($_SESSION['historial'])) {
      $_SESSION['historial'] = [];
    }

    if (isset($_POST['accion']) && $_POST['accion'] === 'borrar') {
      $_SESSION['historial'] = [];
    }

    if (isset($_POST['accion']) && $_POST['accion'] === 'calcular') {
      $num1 = floatval($_POST['num1']);
      $num2 = floatval($_POST['num2']);
      $op   = $_POST['operador'];
      $calc = new Calculadora();
      $res  = $calc->calcular($num1, $op, $num2);
      $simbolo = $op === '%' ? '% de' : $op;
      $_SESSION['historial'][] = "$num1 $simbolo $num2 = $res";
    }
    ?>

    <div class="card">
      <div class="pantalla">
        <div class="pantalla-expr" id="expr"></div>
        <div class="pantalla-num" id="pantalla">0</div>
      </div>

      <div class="teclado">
        <div class="tecla tecla-clear" onclick="limpiar()">C</div>
        <div class="tecla" onclick="borrarUltimo()">⌫</div>
        <div class="tecla" onclick="setOperador('%')">%</div>
        <div class="tecla tecla-op" onclick="setOperador('/')">÷</div>

        <div class="tecla" onclick="agregarNum('7')">7</div>
        <div class="tecla" onclick="agregarNum('8')">8</div>
        <div class="tecla" onclick="agregarNum('9')">9</div>
        <div class="tecla tecla-op" onclick="setOperador('*')">×</div>

        <div class="tecla" onclick="agregarNum('4')">4</div>
        <div class="tecla" onclick="agregarNum('5')">5</div>
        <div class="tecla" onclick="agregarNum('6')">6</div>
        <div class="tecla tecla-op" onclick="setOperador('-')">−</div>

        <div class="tecla" onclick="agregarNum('1')">1</div>
        <div class="tecla" onclick="agregarNum('2')">2</div>
        <div class="tecla" onclick="agregarNum('3')">3</div>
        <div class="tecla tecla-op" onclick="setOperador('+')">+</div>

        <div class="tecla" onclick="agregarNum('0')" style="grid-column: span 2">0</div>
        <div class="tecla" onclick="agregarNum('.')">.</div>
        <div class="tecla tecla-igual" onclick="calcular()" style="grid-column: span 1">=</div>
      </div>

      <form method="POST" id="formCalc" style="display:none">
        <input type="hidden" name="accion" value="calcular">
        <input type="hidden" name="num1" id="num1">
        <input type="hidden" name="num2" id="num2">
        <input type="hidden" name="operador" id="operador">
      </form>
    </div>

    <?php if (!empty($_SESSION['historial'])): ?>
    <div class="historial">
      <div class="historial-titulo">
        Historial
        <form method="POST" style="margin:0">
          <input type="hidden" name="accion" value="borrar">
          <button type="submit" class="btn-borrar">Borrar historial</button>
        </form>
      </div>
      <?php foreach (array_reverse($_SESSION['historial']) as $item): ?>
        <div class="historial-item"><?php echo htmlspecialchars($item); ?></div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

  </div>

  <script>
    let numActual = '0';
    let numAnterior = '';
    let operador = '';
    let esperandoSegundo = false;

    function actualizar() {
      document.getElementById('pantalla').textContent = numActual;
      document.getElementById('expr').textContent = numAnterior && operador
        ? numAnterior + ' ' + operador : '';
    }

    function agregarNum(val) {
      if (val === '.' && numActual.includes('.')) return;
      if (esperandoSegundo) { numActual = val; esperandoSegundo = false; }
      else { numActual = numActual === '0' && val !== '.' ? val : numActual + val; }
      actualizar();
    }

    function setOperador(op) {
      numAnterior = numActual;
      operador = op;
      esperandoSegundo = true;
      actualizar();
    }

    function limpiar() {
      numActual = '0'; numAnterior = ''; operador = ''; esperandoSegundo = false;
      actualizar();
    }

    function borrarUltimo() {
      numActual = numActual.length > 1 ? numActual.slice(0, -1) : '0';
      actualizar();
    }

    function calcular() {
      if (!operador || !numAnterior) return;
      document.getElementById('num1').value = numAnterior;
      document.getElementById('num2').value = numActual;
      document.getElementById('operador').value = operador;
      document.getElementById('formCalc').submit();
    }
  </script>

</body>
</html>