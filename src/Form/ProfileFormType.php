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
                'disabled' => $options['body_mass_disabled'],
                'label' => 'auth.field.body_mass',
                'required' => false,
                'empty_data' => null,
                'attr' => ['inputmode' => 'decimal'],
            ])
            ->add('heightCm', TextType::class, [
                'disabled' => $options['height_disabled'],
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

        if ($options['details_snapshot'] !== null) {
            $builder->add('detailsSnapshot', HiddenType::class, [
                'mapped' => false,
                'data' => $options['details_snapshot'],
                'constraints' => [
                    new NotBlank(message: 'validation.profile.reload', groups: ['profile']),
                    new Regex(
                        pattern: '/\A(?:[0-9]{1,5}(?:\.[0-9]{1,3})?)?\|(?:[0-9]{4}-[0-9]{2}-[0-9]{2})?\|(?:[0-9]{1,5}(?:\.[0-9]{1,2})?)?\|.{0,24}\z/us',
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
            'details_snapshot' => null,
            'body_mass_disabled' => false,
            'height_disabled' => false,
        ]);
        $resolver->setAllowedTypes('details_snapshot', ['null', 'string']);
        $resolver->setAllowedTypes('body_mass_disabled', 'bool');
        $resolver->setAllowedTypes('height_disabled', 'bool');
    }
}
