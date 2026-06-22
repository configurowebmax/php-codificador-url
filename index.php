<?php
/**
 * Codificador/Decodificador de URL
 */
header('Content-Type: text/html; charset=utf-8');

$entrada = ''; $accion = 'encode';
$resultado = null; $error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $entrada = $_POST['entrada'] ?? '';
    $accion  = $_POST['accion'] ?? 'encode';

    if ($entrada !== '') {
        $resultado = ($accion === 'encode') ? rawurlencode($entrada) : rawurldecode($entrada);
    } else {
        $error = 'Debes ingresar texto.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Codificador y Decodificador de URL Online | ConfiguroWeb</title>
<meta name="description" content="Codifica (encode) o decodifica (decode) URLs y parámetros. Convierte caracteres especiales a %20, %3F, etc. Gratis en ConfiguroWeb.">
<meta name="keywords" content="codificador url, encode decode, url encoder, percent encoding, rawurlencode">
<link rel="canonical" href="https://demoscweb.com/github/php-codificador-url/">
<script type="application/ld+json">
{"@context":"https://schema.org","@type":"WebApplication","name":"Codificador de URL","applicationCategory":"UtilitiesApplication","operatingSystem":"Any","offers":{"@type":"Offer","price":"0","priceCurrency":"USD"},"author":{"@type":"Person","name":"ConfiguroWeb","url":"https://configuroweb.com"}}
</script>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header>
  <h1>🔗 Codificador de URL</h1>
  <p class="subtitle">Codifica o decodifica URLs y parámetros</p>
</header>
<main>
  <form method="POST">
    <label for="accion">Acción</label>
    <select name="accion" id="accion">
      <option value="encode" <?php echo $accion==='encode'?'selected':''; ?>>Codificar (Encode) → %20 %3F %26</option>
      <option value="decode" <?php echo $accion==='decode'?'selected':''; ?>>Decodificar (Decode) → texto legible</option>
    </select>

    <label for="entrada">Texto / URL</label>
    <textarea name="entrada" id="entrada" rows="5" placeholder="Ej: https://ejemplo.com/buscar?q=hola mundo&lang=es" required><?php echo htmlspecialchars($entrada); ?></textarea>

    <button type="submit" class="btn-primary">🔗 Procesar</button>
  </form>

  <?php if ($error): ?>
    <p class="error">⚠️ <?php echo htmlspecialchars($error); ?></p>
  <?php endif; ?>

  <?php if ($resultado !== null): ?>
  <div class="resultados">
    <h2>Resultado</h2>
    <div class="tarjeta-destacada">
      <span class="etiqueta">Salida (<?php echo $accion==='encode'?'codificada':'decodificada'; ?>)</span>
      <textarea rows="5" readonly style="width:100%;font-family:monospace;font-size:1rem;padding:.8rem;border-radius:8px;border:1px solid #ccc"><?php echo htmlspecialchars($resultado); ?></textarea>
    </div>
    <p class="interpretacion">
      🔗 <?php echo $accion==='encode'
        ? 'Los caracteres especiales (espacios, ?, &, =, ñ, acentos) se convirtieron a su forma segura para URL (%XX).'
        : 'Los códigos %XX se convirtieron de vuelta a caracteres legibles.'; ?>
    </p>
  </div>
  <?php endif; ?>

  <section class="info">
    <h2>¿Para qué sirve?</h2>
    <p>La <strong>codificación de URL</strong> (percent-encoding) convierte caracteres no permitidos en una URL a una forma segura usando %XX. Por ejemplo, el espacio se vuelve <code>%20</code>, <code>?</code> se vuelve <code>%3F</code>, y la <code>ñ</code> se vuelve <code>%C3%B1</code>.</p>
    <p>Es esencial al pasar parámetros en la URL (ej. búsquedas, filtros, redirecciones con datos) y al consumir APIs.</p>
  </section>
</main>
<footer>
  <p>Desarrollado por <a href="https://configuroweb.com" target="_blank">ConfiguroWeb</a> ·
     <a href="https://appscweb.com/citas/" target="_blank">Sistema de Citas</a> ·
     <a href="https://appscweb.com/negocios/" target="_blank">Gestión de Negocios</a></p>
  <p>&copy; <?php echo date('Y'); ?> ConfiguroWeb</p>
</footer>
<script src="assets/script.js"></script>
</body>
</html>