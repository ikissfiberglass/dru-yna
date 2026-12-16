<?php

declare(strict_types=1);

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;

final class RegistrationFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('email', EmailType::class, [
                'label' => 'auth.field.email',
                'attr' => ['autocomplete' => 'email'],
            ])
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
            ])
            ->add('plainPassword', RepeatedType::class, [
                'type' => PasswordType::class,
                'mapped' => false,
                'invalid_message' => 'validation.password.mismatch',
                'first_options' => [
                    'label' => 'auth.field.password',
                    'attr' => ['autocomplete' => 'new-password'],
                ],
                'second_options' => [
                    'label' => 'auth.field.password_repeat',
                    'attr' => ['autocomplete' => 'new-password'],
                ],
                'constraints' => [
                    new NotBlank(message: 'validation.password.blank', groups: ['register']),
                    new Length(
                        min: 8,
                        max: 4096,
                        minMessage: 'validation.password.min',
                        groups: ['register'],
                    ),
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
            'validation_groups' => ['register'],
        ]);
    }
}
