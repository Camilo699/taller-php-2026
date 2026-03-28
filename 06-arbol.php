<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Árbol Binario</title>
  <link rel="stylesheet" href="estilo.css">
  <style>
    .arbol {
      display: flex;
      flex-direction: column;
      align-items: center;
      margin-top: 16px;
    }
    .nivel {
      display: flex;
      justify-content: center;
      gap: 20px;
      margin-bottom: 10px;
    }
    .nodo {
      background: #1a1a2e;
      color: #fff;
      width: 40px;
      height: 40px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: bold;
      font-size: 14px;
    }
    .nodo-vacio {
      width: 40px;
      height: 40px;
    }
    .lineas {
      display: flex;
      justify-content: center;
      gap: 20px;
      height: 20px;
    }
    .linea-izq {
      width: 40px;
      border-top: 2px solid #1a1a2e;
      border-left: 2px solid #1a1a2e;
      border-radius: 4px 0 0 0;
      margin-top: 0;
      align-self: flex-start;
    }
    .linea-der {
      width: 40px;
      border-top: 2px solid #1a1a2e;
      border-right: 2px solid #1a1a2e;
      border-radius: 0 4px 0 0;
      align-self: flex-start;
    }
    .linea-vacia {
      width: 40px;
    }
  </style>
</head>
<body>

  <div class="topbar">
    <span class="logo">Árbol Binario</span>
    <a href="index.php" class="back">← Volver</a>
  </div>

  <div class="contenedor">
    <p class="page-title">Árbol Binario</p>
    <p class="page-sub">Construye un árbol binario a partir de sus recorridos</p>

    <?php
    class NodoArbol {
      public $valor;
      public $izquierdo;
      public $derecho;

      public function __construct($valor) {
        $this->valor     = $valor;
        $this->izquierdo = null;
        $this->derecho   = null;
      }
    }

    class ArbolBinario {
      public $raiz;

      public function __construct() {
        $this->raiz = null;
      }

      public function construirDesdePreorderInorder($preorder, $inorder) {
        if (empty($preorder) || empty($inorder)) return null;
        $raizVal = $preorder[0];
        $nodo    = new NodoArbol($raizVal);
        $idx     = array_search($raizVal, $inorder);
        $inIzq   = array_slice($inorder, 0, $idx);
        $inDer   = array_slice($inorder, $idx + 1);
        $preIzq  = array_slice($preorder, 1, count($inIzq));
        $preDer  = array_slice($preorder, 1 + count($inIzq));
        $nodo->izquierdo = $this->construirDesdePreorderInorder($preIzq, $inIzq);
        $nodo->derecho   = $this->construirDesdePreorderInorder($preDer, $inDer);
        return $nodo;
      }

      public function construirDesdePostorderInorder($postorder, $inorder) {
        if (empty($postorder) || empty($inorder)) return null;
        $raizVal = $postorder[count($postorder) - 1];
        $nodo    = new NodoArbol($raizVal);
        $idx     = array_search($raizVal, $inorder);
        $inIzq   = array_slice($inorder, 0, $idx);
        $inDer   = array_slice($inorder, $idx + 1);
        $postIzq = array_slice($postorder, 0, count($inIzq));
        $postDer = array_slice($postorder, count($inIzq), count($inDer));
        $nodo->izquierdo = $this->construirDesdePostorderInorder($postIzq, $inIzq);
        $nodo->derecho   = $this->construirDesdePostorderInorder($postDer, $inDer);
        return $nodo;
      }

      public function obtenerNiveles($raiz) {
        if ($raiz === null) return [];
        $niveles = [];
        $cola    = [[$raiz, 0]];
        while (!empty($cola)) {
          [$nodo, $nivel] = array_shift($cola);
          $niveles[$nivel][] = $nodo->valor;
          if ($nodo->izquierdo)  $cola[] = [$nodo->izquierdo, $nivel + 1];
          if ($nodo->derecho)    $cola[] = [$nodo->derecho,   $nivel + 1];
        }
        return $niveles;
      }
    }

    function parsear($texto) {
      $texto = trim($texto);
      $partes = preg_split('/[\s,→\-]+/u', $texto);
      return array_filter($partes, fn($p) => $p !== '');
    }
    ?>

    <div class="card">
      <form method="POST">
        <label>Recorrido Preorden (opcional)</label>
        <input type="text" name="preorden"
               value="<?php echo isset($_POST['preorden']) ? htmlspecialchars($_POST['preorden']) : ''; ?>"
               placeholder="Ej: A B D E C">

        <label>Recorrido Inorden (opcional)</label>
        <input type="text" name="inorden"
               value="<?php echo isset($_POST['inorden']) ? htmlspecialchars($_POST['inorden']) : ''; ?>"
               placeholder="Ej: D B E A C">

        <label>Recorrido Postorden (opcional)</label>
        <input type="text" name="postorden"
               value="<?php echo isset($_POST['postorden']) ? htmlspecialchars($_POST['postorden']) : ''; ?>"
               placeholder="Ej: D E B C A">

        <button type="submit" class="btn">CONSTRUIR ÁRBOL</button>
      </form>
    </div>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $preorden  = isset($_POST['preorden'])  ? array_values(parsear($_POST['preorden']))  : [];
      $inorden   = isset($_POST['inorden'])   ? array_values(parsear($_POST['inorden']))   : [];
      $postorden = isset($_POST['postorden']) ? array_values(parsear($_POST['postorden'])) : [];

      $arbol = new ArbolBinario();
      $raiz  = null;

      if (!empty($preorden) && !empty($inorden)) {
        $raiz = $arbol->construirDesdePreorderInorder($preorden, $inorden);
      } elseif (!empty($postorden) && !empty($inorden)) {
        $raiz = $arbol->construirDesdePostorderInorder($postorden, $inorden);
      } else {
        echo "<div class='resultado'><div class='etiqueta'>Error</div>
              <div class='serie'>Debes ingresar al menos Inorden + Preorden o Inorden + Postorden.</div></div>";
      }

      if ($raiz !== null) {
        $niveles = $arbol->obtenerNiveles($raiz);
        echo "<div class='resultado'>";
        echo "<div class='etiqueta'>Árbol construido por niveles</div>";
        echo "<div class='arbol'>";
        foreach ($niveles as $nivel => $nodos) {
          echo "<div class='nivel'>";
          foreach ($nodos as $val) {
            echo "<div class='nodo'>" . htmlspecialchars($val) . "</div>";
          }
          echo "</div>";
        }
        echo "</div>";
        echo "</div>";
      }
    }
    ?>

  </div>

</body>
</html>