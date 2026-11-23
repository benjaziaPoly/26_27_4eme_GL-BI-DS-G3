<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class InscriptionController extends AbstractController
{
    #[Route('/inscription', name: 'app_inscription')]
    public function index(): JsonResponse
    {
        return $this->json([
            'message' => 'Welcome to your new controller!',
            'path' => 'src/Controller/InscriptionController.php',
        ]);
    }

 #[Route('/inscription/html',name:'test_html')]
    public function indexhtml():Response
    {   $number=random_int(0,100);
        return new Response("<html><body>La valeur du nombre =".$number."</body></html>");

    }
    
 #[Route('/inscription/number',name:'number')]
    public function number():Response
    {   $number=random_int(0,100);
       
         return $this->render("inscription/number.html.twig",
         [
            "numberParam"=>$number,
            "dateduJour"=>new \DateTimeImmutable("now"),
            "nomPage" => "Accueil",
            "estOuvert" => true
                    ]);
 
    }
     #[Route('/Accueil',name:'accueil')]
    public function welcome():Response
    {   $number=random_int(0,100);
        return $this->render("inscription/accueil.html.twig",
         ["number"=>$number]);
 
    }

    #[Route('/inscription/indicateur',name:'indicateurs')]
    public function indicateurs():Response{
        $indicateurs=[
            ['libelle'=>'Taux de réussite','valeur'=>87.4567,'unite'=>'%'],
            ['libelle'=>"Nombre d'etudiants",'valeur'=>1245,'unite'=>''],
            ['libelle'=>'Budget consommé','valeur'=>15230.5,'unite'=>'DT'],
        ];
        return $this->render('inscription/indicateur.html.twig',["indicateurs"=>$indicateurs]);
    }
}
