<?php

namespace App\Form;

use App\Entity\Note;
use App\Entity\User;
use App\Repository\NoteRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class NoteType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $user = $options['user'];
        $currentNoteId = $options['current_note']?->getId();

        $builder
            ->add('title')
            ->add('content')
            ->add('isPublic')
            ->add('privatePassword')
            ->add('relatedNotes', EntityType::class, [
                'class' => Note::class,
                'choice_label' => 'title',
                'multiple' => true,
                'required' => false,
                'label' => 'Notes liées',
                'query_builder' => function (NoteRepository $repository) use ($user, $currentNoteId) {
                    $qb = $repository->createQueryBuilder('n')
                        ->where('n.user = :user')
                        ->setParameter('user', $user);

                    if (null !== $currentNoteId) {
                        $qb->andWhere('n.id != :currentNoteId')
                            ->setParameter('currentNoteId', $currentNoteId);
                    }

                    return $qb;
                },
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Note::class,
            'current_note' => null,
        ]);
        $resolver->setRequired('user');
        $resolver->setAllowedTypes('user', User::class);
        $resolver->setAllowedTypes('current_note', ['null', Note::class]);
    }
} 