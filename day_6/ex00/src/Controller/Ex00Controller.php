<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use PDO;
use PDOException;

use Symfony\Component\DependencyInjection\Attribute\Autowire;

class Ex00Controller extends AbstractController
{
    #[Route('/ex00', name: 'ex00_index')]
    public function index(): Response
    {
        return $this->render('ex00/index.html.twig');
    }

    public function create(
    #[Autowire('%app.database_path%')] string $dbPath
    ): Response
    {
        $message = '';
        $success = false;
        try{
            $pdo = new PDO('sqlite:' . $dbPath);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $sql = <<< SQL
            CREATE TABLE IF NOT EXISTS persons (
                id INTEGER PRIMARY KEY,
                username VARCHAR(255) UNIQUE,
                name VARCHAR(255),
                email VARCHAR(255) UNIQUE,
                enable BOOLEAN,
                birthdate DATETIME,
                address TEXT
            );
            SQL;
        $pdo->exec($sql);
        $message = 'Table persons successfully created';
        $success = true;

        } catch (PDOException $e) {
            $message = 'Error while creating the table: ' . $e->getMessage();
            $success = false;
        }
        return $this->render('ex00/index.html.twig', [
            'message' => $message,
            'success' => $success,
        ]);
    }
}

