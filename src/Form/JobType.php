<?php

namespace App\Form;

use App\Entity\Image;
use App\Entity\Job;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class JobType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('type',TextType::class, ["label" => "Type Job" ])
            ->add('company')
            ->add('description')
            ->add('expiresAt', null, [
                'widget' => 'single_text'
            ])
            ->add('email')
            ->add('image', EntityType::class, [
                'class' => Image::class,
                'choice_label' => 'alt',
            ])
            ->add('enregistrer',SubmitType::class,['label'=>'Enregistrer'])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Job::class,
        ]);
    }
}
