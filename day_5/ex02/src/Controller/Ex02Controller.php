<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Validator\Constraints\NotBlank;

use Symfony\Component\DependencyInjection\Attribute\Autowire;


class Ex02Controller extends AbstractController
{
    #[Route('/e02', name: 'e02_index')]
    public function index(
        #[Autowire('%e02.file_name%')] string $filename,
        #[Autowire('%kernel.project_dir%')] string $projectDir,
        Request $request
        ): Response
    {
        $form = $this->createFormBuilder()
            ->add('message', TextType::class,[
                'label' => 'Message',
                'constraints' => [
                    new NotBlank([
                        'message' => 'Le message ne peut pas être vide.'
                    ]),
                ],
            ])
            ->add('includeTimestamp', ChoiceType::class,[
                'label'=>'Include timestamp',
                'choices' => [
                    'Yes' => 'Yes',
                    'No' => 'No',
                ],
            ])
            ->add('submit', SubmitType::class, [
                'label' => 'Envoyer',
            ])
            ->getForm();

        $form->handleRequest($request);
        $lastLine = null;

        if ($form->isSubmitted() && $form->isValid())
            {
                $data = $form->getData();
                if ($data['includeTimestamp'] === 'Yes')
                    {
                        $data['message'] = $data['message'] . " " . date('Y-m-d H:i:s');
                    }
                file_put_contents($projectDir . '/' . $filename, $data['message'] . PHP_EOL,FILE_APPEND);
                $lastLine = $data['message'];
            }

        return $this->render('e02/index.html.twig', [
            'form' => $form,
            'lastLine' => $lastLine,
        ]);
    }
}


