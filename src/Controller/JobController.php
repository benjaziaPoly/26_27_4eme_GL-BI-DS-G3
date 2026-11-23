<?php

namespace App\Controller;

use App\Entity\Candidature;
use App\Entity\Image;
use App\Entity\Job;
use App\Form\JobType;
use Doctrine\ORM\EntityManagerInterface;
use  Symfony\Bridge\Doctrine\Form\Type\EntityType;       
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class JobController extends AbstractController
{
    #[Route('/job', name:'list_job')]
    public function index(EntityManagerInterface $em){
          $jobs=$em->getRepository(Job::class)->findAll();
          return $this->render('job/index.html.twig',['jobs'=>$jobs]);
    }
    
    #[Route('/job/add', name:'job_add_formulaire')]
    public function addJob(EntityManagerInterface $em, Request $request){
     $job=new Job();
     $form=$this->createForm(JobType::class,$job);
     $form->handleRequest($request);
     if($form->isSubmitted()){
        $em->persist($job);
        $em->flush();
     }
     //return view 

    }

    #[Route('/job/create-candidature', name:'job_add_candidature')]
    public function addjobCandidature(Request $request, EntityManagerInterface $em){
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
        return $this->render('job/candidature_add.html.twig',["form"=>$form->createView()]);  

    }

    #[Route('/job/create-demo', name: 'app_job')]
    public function createDemo(EntityManagerInterface  $em): Response
    {
        $job = new Job();
        $job->setType('CDD');
        $job->setCompany('Société 3');
        $job->setDescription('Ingénieur DEVOPs');
        $job->setEmail('contact@societe3.com');
        $job->setExpiresAt(new \DateTimeImmutable(' +50 days'));
        //-----------Ajout d'une image
        $image=new Image();
        $image->setUrl("https://onlinedegrees.sandiego.edu/wp-content/uploads/2020/08/USD-Cyber-Entry-Level-Job-Career-Guide-1-1-1.jpeg");
        $image->setAlt("offre job de reve");
        //  affecter image cree au job en cours
        $job->setImage($image);
        // ----------ajouter les candidatures pour ce job
        $candidat1=new Candidature();
        $candidat1->setCandidat("Ali ben saleh");
        $candidat1->setContenu("ing en info ds");
        $candidat1->setDate(new \DateTime());
        $candidat1->setJob($job);
     // ----------ajouter les candidatures pour ce job
        $candidat2=new Candidature();
        $candidat2->setCandidat("Sami Mahdmoud");
        $candidat2->setContenu("ingénieur BI");
        $candidat2->setDate(new \DateTime());
        $candidat2->setJob($job);
        //save des candidatures
        $em->persist($candidat1);
        $em->persist($candidat2);
     
        //sauvegarde table
        $em->persist($job);
        $em->flush();
        return $this->render('job/create.html.twig', ['id'=>$job->getId()]);
            
    }
    #[Route('/job/{id}',name:'job_show')]
    public function show(EntityManagerInterface $em, int $id):Response {
        /**
         * find => une recherche selon Id => where id=$id
         *   Repository(class::Job)->find(10)
         *   retour: 1Ligne / 0
         * findall  => select * , retour tableau
         * findby() => ["type"=>"cdi","ville" =>"sousse" ], retour 0, Tableau
         * findoneby()=> ["type"=>"cdi" ] retour 1 Ligne / 0 
         */
         $job=$em->getRepository(Job::class)->find($id);
         $listCandidats=$em->getRepository(Candidature::class)
           ->findBy(["job"=>$job]);// ou $id
           
         return $this->render("job/show.html.twig",
         ["job"=>$job,"candidatures"=>$listCandidats]);
    }
}
