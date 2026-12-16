<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class Ex01Controller extends AbstractController
{
    private array $articles = [
        'cepes' => [
            'title' => 'Les délicieuses cèpes.',
            'content' => 'Les cèpes sont des champignons forestiers très recherchés appartenant au genre Boletus.',
        ],
        'chanterelles' => [
            'title' => 'Les belles chanterelles.',
            'content' => 'La chanterelle désigne en français plusieurs champignons comestibles de la famille des Cantharellaceae'
        ],
        'morilles' => [
            'title' => 'Les chères morilles.',
            'content' => 'La morille (Morchella) est un champignon printanier très recherché pour sa chair creuse et alvéolée au goût fin et boisé.'
        ],
    ];

    #[Route('/e01', name: 'e01_index')]
    public function index(): Response
    {
        return $this->render('e01/index.html.twig', [
            'articles' => $this->articles,
        ]);
    }

    #[Route('/e01/{article}', name: 'e01_article')]
    public function article(string $article): Response
    {
        if (!isset($this->articles[$article])){
            return $this->index();
        }

        return $this->render('e01/article.html.twig', [
            'article' => $this->articles[$article],
        ]);
    }
}


