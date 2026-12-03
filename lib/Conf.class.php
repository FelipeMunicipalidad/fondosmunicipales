<?php
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
date_default_timezone_set('America/Santiago');

if (!defined("ROOT")) define("ROOT", "/fondosmunicipales");
if (!defined("APPNAME")) define("APPNAME", "Fondo Municipal Micro Inversión Barrial 2026 - 2027 | Puente Alto");

if (!defined('IMAGES_PATH')) define('IMAGES_PATH', 'assets/images/');
if (!defined('FONTS_PATH')) define('FONTS_PATH', 'assets/fonts/');

// Enlaces institucionales, formulario y carpetas Drive
if (!defined('URL_POSTULACION_CLAVEUNICA')) define('URL_POSTULACION_CLAVEUNICA', 'https://tramites.mpuentealto.cl/');
if (!defined('URL_DRIVE_BASES')) define('URL_DRIVE_BASES', 'https://drive.google.com/');
if (!defined('URL_DRIVE_ANEXOS')) define('URL_DRIVE_ANEXOS', 'https://drive.google.com/');
if (!defined('LINK_VIDEO_YOUTUBE')) define('LINK_VIDEO_YOUTUBE', 'https://www.youtube.com/');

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

    static function urlPostulacion()
    {
        return defined('URL_POSTULACION_CLAVEUNICA') ? URL_POSTULACION_CLAVEUNICA : 'https://tramites.mpuentealto.cl/';
    }

    static function urlDescargaBases()
    {
        return defined('URL_DRIVE_BASES') ? URL_DRIVE_BASES : '#';
    }

    static function urlDescargaAnexos()
    {
        return defined('URL_DRIVE_ANEXOS') ? URL_DRIVE_ANEXOS : '#';
    }

    static function urlVideo()
    {
        return defined('LINK_VIDEO_YOUTUBE') ? LINK_VIDEO_YOUTUBE : 'https://www.youtube.com/watch?v=ZQpBUiFeAsc';
    }
}
