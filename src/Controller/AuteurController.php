<?php
namespace App\Controller;

use App\Entity\Auteur;
use App\Form\AuteurType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/auteurs')]
class AuteurController extends AbstractController
{
    #[Route('/', name:'auteur_index')]
    public function index(EntityManagerInterface $em): Response
    {
        $auteurs = $em->getRepository(Auteur::class)->findAll();
        return $this->render('auteur/index.html.twig', ['auteurs' => $auteurs]);
    }

    #[Route('/new', name:'auteur_new')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $auteur = new Auteur();
        $form = $this->createForm(AuteurType::class, $auteur);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($auteur);
            $em->flush();
            return $this->redirectToRoute('auteur_index');
        }

        return $this->render('auteur/new.html.twig', ['form' => $form->createView()]);
    }
}
