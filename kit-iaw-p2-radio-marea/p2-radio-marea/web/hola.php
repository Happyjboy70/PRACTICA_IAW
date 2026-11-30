<?php declare(strict_types=1);
// 👀 La cabecera de todas las páginas de la radio. Se incluye con require, nunca se pide desde el navegador (A4).
require __DIR__ . '/inc/util.php';



$nombre  = $_GET['nombre'] ?? 'oyente';

?>


<main>
  <h2>Manda un saludo</h2>
  <?php if mb_strlen($nombre) > 20 :?>
  <p class="nota">nombre demasiado largo, <?http_response_code(400)?></p>
  <?php endif; ?>
  <?php if ($nombre !== 'oyente'): ?>
    <p class="nota">📨 hola, <?= e($nombre) ?></p>
  <?php endif; ?>
  <form method="get">
    <label>Tu nombre <input name="nombre" value="<?= e($nombre) ?>"></label>
    <button>Enviar</button>
  </form>
</main>
</body></html>

