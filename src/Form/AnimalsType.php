<?php

namespace App\Form;

use App\Entity\Animals;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * Formulaire pour créer/modifier un animal
 * Contient tous les champs nécessaires
 */
class AnimalsType extends AbstractType
{
    /**
     * Construit le formulaire avec tous les champs
     */
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            // Champ nom de l'animal
            ->add('name', TextType::class, [
                'label' => 'Nom de l\'animal'
            ])
            // Menu déroulant pour le type d'animal
            ->add('type', ChoiceType::class, [
                'label' => 'Type d\'animal',
                'choices' => [
                    'Chien' => 'Chien',
                    'Chat' => 'Chat',
                    'Oiseau' => 'Oiseau',
                    'Poisson' => 'Poisson',
                    'Reptile' => 'Reptile',
                    'Autre' => 'Autre'
                ]
            ])
            // Zone de texte pour la description
            ->add('description', TextareaType::class, [
                'label' => 'Description',
                'attr' => ['rows' => 4]
            ])
            // Champ pour uploader une photo
            ->add('imageFile', FileType::class, [
                'label' => 'Photo de l\'animal',
                'mapped' => false,  // Pas lié directement à l'entité
                'required' => false, // Pas obligatoire
                'attr' => ['accept' => 'image/*'] // Accepte seulement les images
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Animals::class,
        ]);
    }
}