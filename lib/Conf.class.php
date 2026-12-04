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
if (!defined('URL_DRIVE_KIT_MIB')) define('URL_DRIVE_KIT_MIB', 'https://drive.google.com/drive/u/1/folders/11v-qn91jseScWIVDB3eQamHylbkkplRO');
if (!defined('URL_DRIVE_BASES')) define('URL_DRIVE_BASES', 'https://drive.google.com/drive/folders/1YzWwa5hWOgOCvW9reNlOQMdowg3CHPTF');
if (!defined('URL_DRIVE_ANEXOS')) define('URL_DRIVE_ANEXOS', 'https://drive.google.com/drive/folders/1-9Fq1yxGVM9Hr_XtAKS43sjSZwEgCCSK');
if (!defined('LINK_VIDEO_YOUTUBE')) define('LINK_VIDEO_YOUTUBE', 'https://www.youtube.com/embed/ZQpBUiFeAsc');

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

    static function urlDescargaKitMib()
    {
        return defined('URL_DRIVE_KIT_MIB') ? URL_DRIVE_KIT_MIB : 'https://drive.google.com/drive/u/1/folders/11v-qn91jseScWIVDB3eQamHylbkkplRO';
    }

    static function urlDescargaBases()
    {
        return defined('URL_DRIVE_BASES') ? URL_DRIVE_BASES : 'https://drive.google.com/drive/folders/1YzWwa5hWOgOCvW9reNlOQMdowg3CHPTF';
    }

    static function urlDescargaAnexos()
    {
        return defined('URL_DRIVE_ANEXOS') ? URL_DRIVE_ANEXOS : 'https://drive.google.com/drive/folders/1-9Fq1yxGVM9Hr_XtAKS43sjSZwEgCCSK';
    }

    static function urlVideo()
    {
        $url = defined('LINK_VIDEO_YOUTUBE') ? LINK_VIDEO_YOUTUBE : 'https://www.youtube.com/embed/ZQpBUiFeAsc';
        if (preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/)([a-zA-Z0-9_-]+)/', $url, $matches)) {
            return 'https://www.youtube.com/embed/' . $matches[1];
        }
        return $url;
    }

    static function urlVideoThumbnail()
    {
        $url = self::urlVideo();
        if (preg_match('/(?:youtube\.com\/(?:embed\/|watch\?v=)|youtu\.be\/)([a-zA-Z0-9_-]+)/', $url, $matches)) {
            return 'https://img.youtube.com/vi/' . $matches[1] . '/hqdefault.jpg';
        }
        return '';
    }
}
