<?php

namespace App\Controller;

use App\Entity\Animals;
use App\Form\AnimalsType;
use App\Repository\AnimalsRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Contrôleur pour gérer les animaux
 * Toutes les pages commencent par /animals
 */
#[Route('/animals')]
class AnimalsController extends AbstractController
{
    /**
     * Page d'accueil - affiche la liste de tous les animaux
     * URL: /animals
     */
    #[Route('/', name: 'app_animals_index', methods: ['GET'])]
    public function index(AnimalsRepository $animalsRepository): Response
    {
        // Récupère tous les animaux de la base de données
        $tousLesAnimaux = $animalsRepository->findAll();
        
        // Affiche la page avec la liste des animaux
        return $this->render('animals/index.html.twig', [
            'animals' => $tousLesAnimaux,
        ]);
    }

    /**
     * Page pour créer un nouvel animal
     * URL: /animals/new
     */
    #[Route('/new', name: 'app_animals_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        // Crée un nouvel animal vide
        $nouvelAnimal = new Animals();
        
        // Crée le formulaire pour cet animal
        $formulaire = $this->createForm(AnimalsType::class, $nouvelAnimal);
        $formulaire->handleRequest($request);

        // Si le formulaire est envoyé et valide
        if ($formulaire->isSubmitted() && $formulaire->isValid()) {
            
            // Gestion de l'upload de l'image
            $fichierImage = $formulaire->get('imageFile')->getData();
            if ($fichierImage) {
                try {
                    // Crée un nom unique pour l'image
                    $nomUnique = time() . '.' . $fichierImage->guessExtension();
                    
                    // Déplace l'image dans le dossier uploads
                    $fichierImage->move('public/uploads/animals', $nomUnique);
                    $nouvelAnimal->setImageName($nomUnique);
                    
                    $this->addFlash('success', 'Image uploadée avec succès !');
                } catch (\Exception $e) {
                    $this->addFlash('error', 'Erreur upload: ' . $e->getMessage());
                }
            }

            // Sauvegarde l'animal en base de données
            $entityManager->persist($nouvelAnimal);
            $entityManager->flush();

            // Redirige vers la liste des animaux
            return $this->redirectToRoute('app_animals_index');
        }

        // Affiche le formulaire de création
        return $this->render('animals/new.html.twig', [
            'animal' => $nouvelAnimal,
            'form' => $formulaire,
        ]);
    }

    #[Route('/{id}', name: 'app_animals_show', methods: ['GET'])]
    public function show(Animals $animal): Response
    {
        return $this->render('animals/show.html.twig', [
            'animal' => $animal,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_animals_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Animals $animal, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(AnimalsType::class, $animal);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Upload de l'image pour la modification (version simple)
            $imageFile = $form->get('imageFile')->getData();
            if ($imageFile) {
                // Nom simple : timestamp + extension
                $newFilename = time() . '.' . $imageFile->guessExtension();
                
                // Déplacer le fichier
                $imageFile->move('public/uploads/animals', $newFilename);
                $animal->setImageName($newFilename);
            }

            $entityManager->flush();

            return $this->redirectToRoute('app_animals_index');
        }

        return $this->render('animals/edit.html.twig', [
            'animal' => $animal,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_animals_delete', methods: ['POST'])]
    public function delete(Request $request, Animals $animal, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$animal->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($animal);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_animals_index');
    }
}