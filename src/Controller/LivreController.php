<?php
namespace App\Controller;

use App\Entity\Livre;
use App\Form\LivreType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/livres')]
class LivreController extends AbstractController
{
    #[Route('/', name:'livre_index')]
    public function index(EntityManagerInterface $em): Response
    {
        $livres = $em->getRepository(Livre::class)->findAll();
        return $this->render('livre/index.html.twig', ['livres' => $livres]);
    }

    #[Route('/new', name:'livre_new')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $livre = new Livre();
        $form = $this->createForm(LivreType::class, $livre);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($livre);
            $em->flush();
            return $this->redirectToRoute('livre_index');
        }

        return $this->render('livre/new.html.twig', ['form' => $form->createView()]);
    }
}
