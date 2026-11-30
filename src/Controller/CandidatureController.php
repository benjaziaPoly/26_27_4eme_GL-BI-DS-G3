<?php

namespace App\Controller;

use App\Entity\Candidature;
use App\Entity\Job;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Session\Session;

final class CandidatureController extends AbstractController
{
    #[Route('/candidature/add', name:'add_candidature')]
    public function addjCandidature(Request $request, EntityManagerInterface $em){
        $candidat=new Candidature();
        $formBuilder=$this->createFormBuilder($candidat)
           ->add('candidat',TextType::class, 
                 ["label"=>"Candidat" , "attr"=> ["placeholder"=>"Nom & prenom Candidat"]])
           ->add('contenu',TextType::class,  ["label"=>"Contenu"])
           ->add('date',DateType::class)
           ->add('job',EntityType::class ,[
              'class' => Job::class,
              'choice_label' =>'description'
           ])
           ->add('Valider',SubmitType::class);
        $form=$formBuilder->getForm();

        $form->handleRequest($request);
        if($form->isSubmitted()){
            $em->persist($candidat);
            $em->flush();
        }
        return $this->render('candidature/add.html.twig',["form"=>$form->createView()]);  

    }
    #[Route('/candidature/edit/{id}',name:'edit_candidiature')]
    public function edit(int $id,EntityManagerInterface $em , Request $request){
       $candidat=$em->getRepository(Candidature::class)->find($id);
       $formBuilder=$this->createFormBuilder($candidat)
           ->add('candidat',TextType::class, 
                 ["label"=>"Candidat" , "attr"=> ["placeholder"=>"Nom & prenom Candidat"]])
           ->add('contenu',TextType::class,  ["label"=>"Contenu"])
           ->add('date',DateType::class)
           ->add('job',EntityType::class ,[
              'class' => Job::class,
              'choice_label' =>'description'
           ])
           ->add('Modifier',SubmitType::class);
        $form=$formBuilder->getForm();

        $form->handleRequest($request);
        if($form->isSubmitted()){
            $em->flush();
            //creer une varaible de session success
               $this->addFlash('success', 'Modification effectuée avec succès !');
            return $this->redirectToRoute('list_candidature');
        }
        return $this->render('candidature/edit.html.twig',["form"=>$form->createView()]);  


    }
    #[Route('/candidature', name: 'list_candidature')]
    public function index(EntityManagerInterface $em): Response
    {
        $listCands=$em->getRepository(Candidature::class)->findAll(); 
        return $this->render('candidature/index.html.twig', [
            'listcandidatures' => $listCands,
        ]);
    }
}
