#!/usr/bin/env php
<?php

require 'vendor/autoload.php';

use Alura\BuscadorCursos\Buscador;
use GuzzleHttp\Client;
use Symfony\Component\DomCrawler\Crawler;

// Teste::teste();
// exit();

$client = new Client([
    'base_uri' => 'https://www.alura.com.br',
    'verify' => false
]);

$crawler = new Crawler();

$buscador = new Buscador($client, $crawler);
$cursos = $buscador->buscar('/cursos-online-programacao/php');

foreach ($cursos as $curso) {
    exibeMensagem($curso . PHP_EOL);
}
