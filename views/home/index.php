<?php
/**
 * FONDO MUNICIPAL DE MICRO INVERSIÓN BARRIAL (MIB 2026-2027)
 * Municipalidad de Puente Alto - Vista Principal (Landing Page)
 * Arquitectura modular seccionada para facilitar la administración y entrega de código.
 */

$imagesPath = Conf::imagesPath();
$urlPostulacion = Conf::urlPostulacion();
$urlDescargaKitMib = Conf::urlDescargaKitMib();
$urlDescargaBases = Conf::urlDescargaBases();
$urlDescargaAnexos = Conf::urlDescargaAnexos();
$urlVideo = Conf::urlVideo();
$urlVideoThumbnail = Conf::urlVideoThumbnail();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Fondo Municipal Micro Inversión Barrial 2026-2027 | Puente Alto</title>
  <meta name="description" content="Conoce las bases y postula al Fondo Municipal de Micro Inversión Barrial (MIB 2026-2027) de la Municipalidad de Puente Alto. Recuperación y hermoseamiento de espacios públicos.">
  
  <!-- Favicon Oficial -->
  <link rel="icon" type="image/png" href="<?php echo $imagesPath; ?>logo_header.png">

  <!-- Iconos Font Awesome 6 -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

  <!-- Estilos Globales, Tipografías y Variables Base -->
  <link rel="stylesheet" href="assets/css/style.css?v=4.1">

  <!-- Estilos Modulares por Sección -->
  <link rel="stylesheet" href="assets/css/sections/header.css?v=1.1">
  <link rel="stylesheet" href="assets/css/sections/hero.css?v=1.4">
  <link rel="stylesheet" href="assets/css/sections/que-es.css?v=1.1">
  <link rel="stylesheet" href="assets/css/sections/requisitos.css?v=1.5">
  <link rel="stylesheet" href="assets/css/sections/kit-postulacion.css?v=1.6">
  <link rel="stylesheet" href="assets/css/sections/como-postular.css?v=1.6">
  <link rel="stylesheet" href="assets/css/sections/faq.css?v=1.1">
  <link rel="stylesheet" href="assets/css/sections/footer.css?v=1.2">
</head>
<body>

  <?php
  // ==========================================
  // INCLUSIÓN MODULAR DE SECCIONES DE LA PÁGINA
  // ==========================================
  require_once __DIR__ . '/sections/header.php';
  require_once __DIR__ . '/sections/hero.php';
  require_once __DIR__ . '/sections/que-es.php';
  require_once __DIR__ . '/sections/requisitos.php';
  require_once __DIR__ . '/sections/kit-postulacion.php';
  require_once __DIR__ . '/sections/como-postular.php';
  require_once __DIR__ . '/sections/faq.php';
  require_once __DIR__ . '/sections/footer.php';
  ?>

  <!-- Scripts Globales -->
  <script src="assets/js/main.js?v=1.1"></script>
</body>
</html>
