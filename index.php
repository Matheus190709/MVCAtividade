<?php
require_once 'controller/SiteController.php';

$pagina = $_GET['pagina'] ?? 'institucional';

$controller = new SiteController();
$controller->carregarPagina($pagina);