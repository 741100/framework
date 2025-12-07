<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Attribute\Route;

class AuteurController extends AbstractController
{
    #[Route('/auteurs', name: 'auteur_index')]
    public function index()
    {
        return $this->render('auteur/index.html.twig');
    }
}
