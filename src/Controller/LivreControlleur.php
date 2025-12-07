<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Attribute\Route;

class LivreController extends AbstractController
{
    #[Route('/livres', name: 'livre_index')]
    public function index()
    {
        return $this->render('livre/index.html.twig');
    }

    #[Route('/livres/{id}', name: 'livre_show')]
    public function show($id)
    {
        return $this->render('livre/show.html.twig', [
            'id' => $id
        ]);
    }
}
