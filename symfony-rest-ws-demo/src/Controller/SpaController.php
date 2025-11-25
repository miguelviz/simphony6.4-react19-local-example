<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class SpaController extends AbstractController
{
    #[Route('/{reactRouting}', name: 'app_spa', requirements: ['reactRouting' => '^(?!api).+'], defaults: ['reactRouting' => null], priority: -1)]
    public function index(): Response
    {
        $projectDir = $this->getParameter('kernel.project_dir');
        $html = file_get_contents($projectDir . '/public/app.html');

        return new Response($html);
    }
}
