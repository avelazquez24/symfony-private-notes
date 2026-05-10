<?php

namespace App\Controller;

use App\Repository\NoteRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
    #[Route(path: '/', name: 'home', methods: ['GET'])]
    public function homePage(NoteRepository $noteRepository): Response
    {
        return $this->render('home.html.twig', [
            'title' => 'Accueil',
            'notes' => $noteRepository->findBy([
                'isPublic' => true,
            ]),
        ]);
    }
}
