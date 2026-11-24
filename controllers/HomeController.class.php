<?php
/**
 * Controlador de Página Principal (Landing Page)
 * Fondo Municipal de Micro Inversión Barrial (MIB 2026-2027)
 */
class HomeController
{
    public function index()
    {
        // Renderizar la vista de la landing page
        if (file_exists(dirname(__FILE__) . "/../views/home/index.php")) {
            require dirname(__FILE__) . "/../views/home/index.php";
        } else {
            echo "Vista no encontrada";
        }
    }
}
