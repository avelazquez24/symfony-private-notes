<?php

namespace App\Controller;

use App\Entity\Note;
use App\Form\NoteType;
use App\Repository\NoteRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/note')]
final class NoteController extends AbstractController
{
    #[Route(name: 'app_note_index', methods: ['GET'])]
    #[IsGranted('ROLE_USER')]
    public function index(NoteRepository $noteRepository): Response
    {
        return $this->render('note/index.html.twig', [
            'notes' => $noteRepository->findBy([
                'user' => $this->getUser(),
            ]),
        ]);
    }

    #[Route('/new', name: 'app_note_new', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_USER')]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $note = new Note();
        $note->setUser($this->getUser());

        $form = $this->createForm(NoteType::class, $note, [
            'user' => $this->getUser(),
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($note);
            $entityManager->flush();

            return $this->redirectToRoute('app_note_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('note/new.html.twig', [
            'note' => $note,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_note_show', methods: ['GET', 'POST'])]
    public function show(Request $request, Note $note): Response
    {
        if ($note->getUser() === $this->getUser()) {
            return $this->render('note/show.html.twig', [
                'note' => $note,
                'error' => null,
            ]);
        }

        if ($note->isPublic()) {
            return $this->render('note/show.html.twig', [
                'note' => $note,
                'error' => null,
            ]);
        }

        $submittedPassword = $request->request->get('private_password');

        if ($request->isMethod('POST')) {
            if ($submittedPassword === $note->getPrivatePassword()) {
                return $this->render('note/show.html.twig', [
                    'note' => $note,
                    'error' => null,
                ]);
            }

            return $this->render('note/private_access.html.twig', [
                'note' => $note,
                'error' => 'Mot de passe incorrect.',
            ]);
        }

        return $this->render('note/private_access.html.twig', [
            'note' => $note,
            'error' => null,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_note_edit', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_USER')]
    public function edit(Request $request, Note $note, EntityManagerInterface $entityManager): Response
    {
        if ($note->getUser() !== $this->getUser()) {
            $this->addFlash('error', "Vous n'êtes pas autorisé à modifier cette note.");

            return $this->redirectToRoute('app_note_index', [], Response::HTTP_SEE_OTHER);
        }

        $form = $this->createForm(NoteType::class, $note, [
            'user' => $this->getUser(),
            'current_note' => $note,
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_note_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('note/edit.html.twig', [
            'note' => $note,
            'form' => $form,
        ]);
    }

    #[Route('/{id}/delete', name: 'app_note_delete', methods: ['POST'])]
    #[IsGranted('ROLE_USER')]
    public function delete(Request $request, Note $note, EntityManagerInterface $entityManager): Response
    {
        if ($note->getUser() !== $this->getUser()) {
            $this->addFlash('error', "Vous n'êtes pas autorisé à supprimer cette note.");

            return $this->redirectToRoute('app_note_index', [], Response::HTTP_SEE_OTHER);
        }

        if ($this->isCsrfTokenValid('delete'.$note->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($note);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_note_index', [], Response::HTTP_SEE_OTHER);
    }
}