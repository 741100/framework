<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Entity\Auteur; // exemple
use App\Entity\Livre;  // exemple

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // Tes données à insérer
        $auteur = new Auteur();
        $auteur->setNom('Victor Hugo');
        $manager->persist($auteur);

        $livre = new Livre();
        $livre->setTitre('Les Misérables');
        $livre->setAuteur($auteur);
        $manager->persist($livre);

        $manager->flush();
    }
}
