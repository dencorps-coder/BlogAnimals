<?php

namespace App\Form;

use App\Entity\Animals;
use App\Entity\Comment;
use App\Entity\Type;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class AnimalsType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('Name')
            ->add('Comment')
            ->add('Type_id', EntityType::class, [
                'class' => Type::class,
                'choice_label' => 'name',
                'placeholder' => 'Sélectionnez un type d\'animal',
                'required' => false,
                'empty_data' => null,
                'attr' => [
                    'class' => 'form-control'
                ]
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
