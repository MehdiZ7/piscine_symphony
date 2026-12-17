<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

use Symfony\Component\DependencyInjection\Attribute\Autowire;

class Ex03Controller extends AbstractController
{
    private $colors = [ 'Black', 'Red', 'Blue', 'Green'];
    private $baseColor = [
        'Black' => [0, 0, 0],
        'Red' => [255,0,0],
        'Blue' => [0,0,255],
        'Green' => [0,255,0],
    ];

    #[Route('/e03', name: 'e03_index')]
    public function index(
        #[Autowire('%e03.number_of_colors%')] int $nbColors
    ): Response
    {
        $rows = [];
        for ($i = 0; $i < $nbColors; $i++)
        {
            $ratio = ($i + 1) / $nbColors;
            $row = [];
            foreach ($this->baseColor as $name => $rgb)
            {
                $red = (int)round(255 - (255 - $rgb[0]) * $ratio);
                $green = (int)round(255 - (255 - $rgb[1]) * $ratio);
                $blue = (int)round(255 - (255 - $rgb[2]) * $ratio);
                $colorsCss = 'rgb(' . $red . ',' . $green . ',' . $blue . ')';
                $row[] = $colorsCss;
            }
            $rows[] = $row;
        }
        return $this->render('e03/index.html.twig', [
            'colors' => $this->colors,
            'rows' => $rows,
        ]);
    }
}
