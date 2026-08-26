<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class DiceController extends AbstractController
{
    #[Route('/dice/{lang<fr|en|ja>}', name: 'app_dice')]
    public function index(string $lang): Response
    {

        return $this->render('dice/index.html.twig', [
            'controller_name' => 'DiceController',
        ]);
    }
}
