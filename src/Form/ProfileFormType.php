<?php

declare(strict_types=1);

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class ProfileFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('username', TextType::class, [
                'label' => 'auth.field.username',
                'attr' => ['autocomplete' => 'nickname'],
            ])
            ->add('bodyMassKg', TextType::class, [
                'label' => 'auth.field.body_mass',
                'required' => false,
                'empty_data' => null,
                'attr' => ['inputmode' => 'decimal'],
            ])
            ->add('heightCm', TextType::class, [
                'label' => 'auth.field.height',
                'required' => false,
                'empty_data' => null,
                'attr' => ['inputmode' => 'decimal'],
            ])
            ->add('profileGoal', TextType::class, [
                'label' => 'auth.field.profile_goal',
                'required' => false,
                'empty_data' => null,
                'attr' => ['maxlength' => 24],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
            'validation_groups' => ['profile'],
            'csrf_token_id' => 'edit_profile',
        ]);
    }
}
