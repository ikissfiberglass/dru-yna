<?php

declare(strict_types=1);

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Regex;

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

        if ($options['body_mass_snapshot'] !== null) {
            $builder->add('bodyMassSnapshot', HiddenType::class, [
                'mapped' => false,
                'data' => $options['body_mass_snapshot'],
                'constraints' => [
                    new NotBlank(message: 'validation.profile.reload', groups: ['profile']),
                    new Regex(
                        pattern: '/\A(?:[0-9]{1,5}(?:\.[0-9]{1,3})?)?\|(?:[0-9]{4}-[0-9]{2}-[0-9]{2})?\z/',
                        message: 'validation.profile.reload',
                        groups: ['profile'],
                    ),
                ],
            ]);
        }
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
            'validation_groups' => ['profile'],
            'csrf_token_id' => 'edit_profile',
            'body_mass_snapshot' => null,
        ]);
        $resolver->setAllowedTypes('body_mass_snapshot', ['null', 'string']);
    }
}
