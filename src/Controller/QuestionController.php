<?php

namespace App\Controller;

use App\Entity\Question;
use App\Entity\UserAnswer;
use App\Repository\QuestionRepository;
use App\Repository\UserAnswerRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class QuestionController extends AbstractController
{
    public function __construct(
        private QuestionRepository $questionRepository,
        private UserAnswerRepository $userAnswerRepository
    ) {
    }

    #[Route('/', name: 'app_question_index')]
    public function index(): Response
    {
        return $this->render('question/index.html.twig');
    }

    #[Route('/api/question/today', name: 'api_question_today', methods: ['GET'])]
    public function getTodayQuestion(): JsonResponse
    {
        $today = new \DateTime();
        $question = $this->questionRepository->findByDate($today);
        
        if (!$question) {
            return new JsonResponse(['error' => 'Aucune question pour aujourd\'hui'], 404);
        }

        return new JsonResponse([
            'date' => $question->getDateString(),
            'question' => $question->getQuestion()
        ]);
    }

    #[Route('/api/question/answered', name: 'api_question_answered', methods: ['GET'])]
    public function hasAnswered(Request $request): JsonResponse
    {
        $userIp = $request->getClientIp();
        $today = new \DateTime();
        
        $userAnswer = $this->userAnswerRepository->hasAnsweredToday($userIp, $today);
        
        return new JsonResponse([
            'hasAnswered' => $userAnswer !== null,
            'attempts' => $userAnswer ? $userAnswer->getAttempts() : 0,
            'isCorrect' => $userAnswer ? $userAnswer->isCorrect() : false
        ]);
    }

    #[Route('/api/question/answer', name: 'api_question_answer', methods: ['POST'])]
    public function submitAnswer(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $userAnswer = $data['answer'] ?? '';
        
        if (empty($userAnswer)) {
            return new JsonResponse(['error' => 'Réponse requise'], 400);
        }

        $userIp = $request->getClientIp();
        $today = new \DateTime();
        
        // Vérifier si l'utilisateur a déjà terminé pour aujourd'hui
        $existingAnswer = $this->userAnswerRepository->hasAnsweredToday($userIp, $today);
        if ($existingAnswer && ($existingAnswer->isCorrect() || $existingAnswer->getAttempts() >= 3)) {
            return new JsonResponse(['error' => 'Vous avez déjà terminé pour aujourd\'hui'], 409);
        }

        // Obtenir la question du jour
        $question = $this->questionRepository->findByDate($today);
        if (!$question) {
            return new JsonResponse(['error' => 'Aucune question pour aujourd\'hui'], 404);
        }

        $isCorrect = $question->isCorrectAnswer($userAnswer);
        $attempts = $existingAnswer ? $existingAnswer->getAttempts() + 1 : 1;

        // Créer ou mettre à jour la réponse utilisateur
        $userAnswerEntity = $this->userAnswerRepository->createOrUpdateAnswer(
            $userIp, 
            $today, 
            $isCorrect, 
            $attempts
        );
        
        $this->userAnswerRepository->save($userAnswerEntity, true);

        if ($isCorrect) {
            return new JsonResponse([
                'correct' => true,
                'successType' => $question->getSuccessType(),
                'successContent' => $question->getSuccessContent()
            ]);
        } else {
            return new JsonResponse([
                'correct' => false,
                'attempts' => $attempts,
                'attemptsLeft' => max(0, 3 - $attempts)
            ]);
        }
    }

    #[Route('/api/question/finished', name: 'api_question_finished', methods: ['POST'])]
    public function markFinished(Request $request): JsonResponse
    {
        $userIp = $request->getClientIp();
        $today = new \DateTime();
        
        // Obtenir la question du jour pour récupérer la bonne réponse
        $question = $this->questionRepository->findByDate($today);
        if (!$question) {
            return new JsonResponse(['error' => 'Aucune question pour aujourd\'hui'], 404);
        }

        // Marquer comme terminé avec 3 tentatives
        $userAnswer = $this->userAnswerRepository->createOrUpdateAnswer($userIp, $today, false, 3);
        $this->userAnswerRepository->save($userAnswer, true);

        return new JsonResponse([
            'correctAnswer' => $question->getAnswer()
        ]);
    }

    #[Route('/api/stats/today', name: 'api_stats_today', methods: ['GET'])]
    public function getTodayStats(): JsonResponse
    {
        $today = new \DateTime();
        $stats = $this->userAnswerRepository->getStatsForDate($today);
        
        return new JsonResponse($stats);
    }
}