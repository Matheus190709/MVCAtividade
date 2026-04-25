<?php

class SiteController
{
    public function carregarPagina($pagina)
    {
        switch ($pagina) {
            case 'login':
                include 'views/login.php';
                break;

            case 'contato':
                include 'views/contato.php';
                break;

            case 'institucional':
            default:
                include 'views/institucional.php';
                break;
        }
    }
}