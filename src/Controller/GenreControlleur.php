<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Attribute\Route;

class GenreController extends AbstractController
{
    #[Route('/genres', name: 'genre_index')]
    public function index()
    {
        return $this->render('genre/index.html.twig');
    }
}
