<?php
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
date_default_timezone_set('America/Santiago');

if (!defined("ROOT")) define("ROOT", "/fondosmunicipales");
if (!defined("APPNAME")) define("APPNAME", "Fondo Municipal Micro Inversión Barrial 2026 - 2027 | Puente Alto");

if (!defined('IMAGES_PATH')) define('IMAGES_PATH', 'assets/images/');
if (!defined('FONTS_PATH')) define('FONTS_PATH', 'assets/fonts/');
if (!defined('DOCS_PATH')) define('DOCS_PATH', 'assets/docs/');

// Enlaces de postulación y descargas institucionales
if (!defined('URL_POSTULACION_CLAVEUNICA')) define('URL_POSTULACION_CLAVEUNICA', 'https://tramites.mpuentealto.cl/');
if (!defined('LINK_VIDEO_YOUTUBE')) define('LINK_VIDEO_YOUTUBE', 'https://www.youtube.com/');
if (!defined('URL_DESCARGA_BASES')) define('URL_DESCARGA_BASES', 'bases.zip');
if (!defined('URL_DESCARGA_ANEXOS')) define('URL_DESCARGA_ANEXOS', 'anexos.zip');

class Conf
{
    function Seed()
    {
        return 'fondosmunicipales';
    }

    function AppName()
    {
        return '/fondosmunicipales';
    }

    static function RootDir()
    {
        return '/fondosmunicipales';
    }

    static function imagesPath()
    {
        $path = defined('IMAGES_PATH') ? IMAGES_PATH : 'assets/images/';
        return rtrim($path, '/') . '/';
    }

    static function fontsPath()
    {
        $path = defined('FONTS_PATH') ? FONTS_PATH : 'assets/fonts/';
        return rtrim($path, '/') . '/';
    }

    static function docsPath()
    {
        $path = defined('DOCS_PATH') ? DOCS_PATH : 'assets/docs/';
        return rtrim($path, '/') . '/';
    }

    static function urlPostulacion()
    {
        return defined('URL_POSTULACION_CLAVEUNICA') ? URL_POSTULACION_CLAVEUNICA : 'https://tramites.mpuentealto.cl/';
    }

    /**
     * Sanitiza el nombre de archivo contra Path Traversal, SSRF y caracteres maliciosos.
     * Solo permite nombres de archivo planos con extensión .zip, .pdf, .rar o .7z dentro de assets/docs/
     */
    private static function sanitizeDownloadPath($fileName)
    {
        if (empty($fileName) || $fileName === '#') {
            return '#';
        }

        // Si es una URL externa segura (https://)
        if (preg_match('/^https?:\/\//i', $fileName)) {
            return filter_var($fileName, FILTER_VALIDATE_URL) ? htmlspecialchars($fileName, ENT_QUOTES, 'UTF-8') : '#';
        }

        // Evitar Path Traversal: basename() elimina ../, ..\, y rutas absolutas
        $cleanName = basename(trim($fileName));

        // Solo permitir caracteres alfanuméricos, guiones, puntos y guiones bajos
        $cleanName = preg_replace('/[^a-zA-Z0-9_\-\.]/', '', $cleanName);

        // Validar extensiones de descarga seguras permitidas
        $extension = strtolower(pathinfo($cleanName, PATHINFO_EXTENSION));
        $extensionesPermitidas = array('zip', 'pdf', 'rar', '7z', 'doc', 'docx', 'xlsx', 'xls');

        if (!in_array($extension, $extensionesPermitidas)) {
            return '#';
        }

        return self::docsPath() . $cleanName;
    }

    static function urlDescargaBases()
    {
        $val = defined('URL_DESCARGA_BASES') ? URL_DESCARGA_BASES : '#';
        return self::sanitizeDownloadPath($val);
    }

    static function urlDescargaAnexos()
    {
        $val = defined('URL_DESCARGA_ANEXOS') ? URL_DESCARGA_ANEXOS : '#';
        return self::sanitizeDownloadPath($val);
    }

    static function urlVideo()
    {
        return defined('LINK_VIDEO_YOUTUBE') ? LINK_VIDEO_YOUTUBE : 'https://www.youtube.com/';
    }
}
