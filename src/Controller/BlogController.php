<?php

namespace App\Controller;

use App\Repository\AnimalsRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class BlogController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    #[Route('/blog', name: 'app_blog')]
    public function index(AnimalsRepository $animalsRepository): Response
    {
        $animals = $animalsRepository->findAll();
        $recentAnimals = array_slice($animals, -3); // Les 3 derniers animaux
        
        return $this->render('blog/index.html.twig', [
            'recentAnimals' => $recentAnimals,
            'totalAnimals' => count($animals),
        ]);
    }
}
