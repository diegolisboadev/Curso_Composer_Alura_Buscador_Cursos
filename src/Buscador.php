<?php

namespace Alura\BuscadorCursos;

use GuzzleHttp\ClientInterface;
use Symfony\Component\DomCrawler\Crawler;

class Buscador
{
    public function __construct(private ClientInterface $client, private Crawler $crawler) 
    {
    }

    public function buscar(string $url): array
    {
        $resposta = $this->client->get($url);

        $this->crawler->addHtmlContent($resposta->getBody());

        $elementosCursos = $this->crawler->filter('span.card-curso__nome');
        $cursos = [];

        foreach ($elementosCursos as $elemento) {
            array_push($cursos, $elemento->textContent);
        }

        return $cursos;
    }
}
