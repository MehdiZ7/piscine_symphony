<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class Ex00Controller
{

    #[Route('/e00/firstpage', name: 'ex00_firstpage')]
    #[Route('/e00/firstpage/', name: 'ex00_firstpage_slash')]
    public function firstPage(): Response
    {
        return new Response('Hello world!');
    }
}
