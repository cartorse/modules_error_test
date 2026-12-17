<?php
// MODULES_ERROR_TEST (17/12/2026) - Módulo de prueba que lanza una excepción al abrir Configurar, para forzar la pantalla de error de PrestaShop.

if (!defined('_PS_VERSION_')) {
    exit;
}

class Modules_Error_Test extends Module
{
    // MODULES_ERROR_TEST (17/12/2026) - Constructor con metadatos. Compat PS 8 y 9.
    public function __construct()
    {
        $this->name = 'modules_error_test';
        $this->tab = 'administration';
        $this->version = '1.0.0';
        $this->author = 'cartorse';
        $this->need_instance = 0;
        $this->bootstrap = true;

        parent::__construct();

        $this->displayName = $this->l('Modules Error Test');
        $this->description = $this->l('Módulo de prueba: al pulsar Configurar lanza una excepción para mostrar la pantalla de error.');
        $this->ps_versions_compliancy = ['min' => '8.0.0', 'max' => '9.99.99'];
    }

    // MODULES_ERROR_TEST (17/12/2026) - Install vacío para que el módulo se pueda instalar sin problema.
    public function install()
    {
        return parent::install();
    }

    // MODULES_ERROR_TEST (17/12/2026) - Uninstall vacío.
    public function uninstall()
    {
        return parent::uninstall();
    }

    // MODULES_ERROR_TEST (17/12/2026) - getContent lanza excepción a propósito para reproducir pantalla de error del BO.
    public function getContent()
    {
        throw new \RuntimeException('Modules Error Test: excepción provocada a propósito para probar pantalla de error.');
    }
}
