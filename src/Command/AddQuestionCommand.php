<?php

namespace App\Command;

use App\Entity\Question;
use App\Repository\QuestionRepository;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:add-question',
    description: 'Ajouter une question d\'exemple'
)]
class AddQuestionCommand extends Command
{
    public function __construct(
        private QuestionRepository $questionRepository
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $today = new \DateTime();
        
        // Vérifier si une question existe déjà pour aujourd'hui
        $existingQuestion = $this->questionRepository->findByDate($today);
        if ($existingQuestion) {
            $io->warning('Une question existe déjà pour aujourd\'hui.');
            return Command::SUCCESS;
        }

        // Créer une question d'exemple
        $question = new Question();
        $question->setDate($today);
        $question->setQuestion('Quelle est la capitale de la France ?');
        $question->setAnswer('Paris');
        $question->setSuccessType('text');
        $question->setSuccessContent('Bravo ! Tu as trouvé la bonne réponse ! 🎉 Paris est effectivement la capitale de la France.');

        $this->questionRepository->save($question, true);

        $io->success('Question d\'exemple ajoutée pour aujourd\'hui !');
        $io->note([
            'Question : ' . $question->getQuestion(),
            'Réponse : ' . $question->getAnswer(),
            'Date : ' . $question->getDate()->format('Y-m-d')
        ]);

        return Command::SUCCESS;
    }
}