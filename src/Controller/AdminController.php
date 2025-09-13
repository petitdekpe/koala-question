<?php

namespace App\Controller;

use App\Entity\Question;
use App\Entity\User;
use App\Repository\QuestionRepository;
use App\Repository\UserAnswerRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/admin')]
class AdminController extends AbstractController
{
    public function __construct(
        private QuestionRepository $questionRepository,
        private UserAnswerRepository $userAnswerRepository,
        private UserRepository $userRepository,
        private EntityManagerInterface $entityManager,
        private ValidatorInterface $validator
    ) {
    }

    #[Route('/', name: 'app_admin_index')]
    #[IsGranted('ROLE_ADMIN')]
    public function index(): Response
    {
        return $this->render('admin/index.html.twig');
    }

    #[Route('/api/questions', name: 'api_admin_questions_list', methods: ['GET'])]
    #[IsGranted('ROLE_ADMIN')]
    public function getQuestions(): JsonResponse
    {
        $questions = $this->questionRepository->findAllOrderedByDate();
        
        $data = array_map(function (Question $question) {
            return [
                'id' => $question->getId(),
                'date' => $question->getDateString(),
                'question' => $question->getQuestion(),
                'answer' => $question->getAnswer(),
                'success_type' => $question->getSuccessType(),
                'success_content' => $question->getSuccessContent(),
                'created_at' => $question->getCreatedAt()->format('Y-m-d H:i:s')
            ];
        }, $questions);
        
        return new JsonResponse($data);
    }

    #[Route('/api/questions', name: 'api_admin_questions_create', methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function createQuestion(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        
        if (!$data) {
            return new JsonResponse(['error' => 'Données invalides'], 400);
        }

        $requiredFields = ['date', 'question', 'answer', 'successType', 'successContent'];
        foreach ($requiredFields as $field) {
            if (empty($data[$field])) {
                return new JsonResponse(['error' => "Le champ '$field' est requis"], 400);
            }
        }

        try {
            $date = new \DateTime($data['date']);
        } catch (\Exception $e) {
            return new JsonResponse(['error' => 'Format de date invalide'], 400);
        }

        // Vérifier si une question existe déjà pour cette date
        $existingQuestion = $this->questionRepository->findByDate($date);
        if ($existingQuestion) {
            return new JsonResponse(['error' => 'Une question existe déjà pour cette date'], 409);
        }

        $question = new Question();
        $question->setDate($date);
        $question->setQuestion($data['question']);
        $question->setAnswer($data['answer']);
        $question->setSuccessType($data['successType']);
        $question->setSuccessContent($data['successContent']);

        $errors = $this->validator->validate($question);
        if (count($errors) > 0) {
            $errorMessages = [];
            foreach ($errors as $error) {
                $errorMessages[] = $error->getMessage();
            }
            return new JsonResponse(['error' => implode(', ', $errorMessages)], 400);
        }

        $this->questionRepository->save($question, true);

        return new JsonResponse([
            'id' => $question->getId(),
            'message' => 'Question créée avec succès'
        ], 201);
    }

    #[Route('/api/questions/{id}', name: 'api_admin_questions_update', methods: ['PUT'])]
    #[IsGranted('ROLE_ADMIN')]
    public function updateQuestion(int $id, Request $request): JsonResponse
    {
        $question = $this->questionRepository->find($id);
        if (!$question) {
            return new JsonResponse(['error' => 'Question non trouvée'], 404);
        }

        $data = json_decode($request->getContent(), true);
        if (!$data) {
            return new JsonResponse(['error' => 'Données invalides'], 400);
        }

        if (isset($data['date'])) {
            try {
                $date = new \DateTime($data['date']);
                $question->setDate($date);
            } catch (\Exception $e) {
                return new JsonResponse(['error' => 'Format de date invalide'], 400);
            }
        }

        if (isset($data['question'])) {
            $question->setQuestion($data['question']);
        }

        if (isset($data['answer'])) {
            $question->setAnswer($data['answer']);
        }

        if (isset($data['successType'])) {
            $question->setSuccessType($data['successType']);
        }

        if (isset($data['successContent'])) {
            $question->setSuccessContent($data['successContent']);
        }

        $errors = $this->validator->validate($question);
        if (count($errors) > 0) {
            $errorMessages = [];
            foreach ($errors as $error) {
                $errorMessages[] = $error->getMessage();
            }
            return new JsonResponse(['error' => implode(', ', $errorMessages)], 400);
        }

        $this->questionRepository->save($question, true);

        return new JsonResponse(['message' => 'Question mise à jour avec succès']);
    }

    #[Route('/api/questions/{id}', name: 'api_admin_questions_delete', methods: ['DELETE'])]
    #[IsGranted('ROLE_ADMIN')]
    public function deleteQuestion(int $id): JsonResponse
    {
        $question = $this->questionRepository->find($id);
        if (!$question) {
            return new JsonResponse(['error' => 'Question non trouvée'], 404);
        }

        $this->questionRepository->remove($question, true);

        return new JsonResponse(['message' => 'Question supprimée avec succès']);
    }

    #[Route('/api/stats/{date}', name: 'api_admin_stats_date', methods: ['GET'])]
    #[IsGranted('ROLE_ADMIN')]
    public function getStatsForDate(string $date): JsonResponse
    {
        try {
            $dateObj = new \DateTime($date);
        } catch (\Exception $e) {
            return new JsonResponse(['error' => 'Format de date invalide'], 400);
        }

        $stats = $this->userAnswerRepository->getStatsForDate($dateObj);
        $question = $this->questionRepository->findByDate($dateObj);

        return new JsonResponse([
            'date' => $date,
            'question' => $question ? $question->getQuestion() : null,
            'stats' => $stats
        ]);
    }

    #[Route('/api/change-password', name: 'api_admin_change_password', methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function changePassword(Request $request, UserPasswordHasherInterface $passwordHasher): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        
        if (!isset($data['currentPassword']) || !isset($data['newPassword'])) {
            return new JsonResponse(['error' => 'Mot de passe actuel et nouveau mot de passe requis'], 400);
        }

        if (strlen($data['newPassword']) < 6) {
            return new JsonResponse(['error' => 'Le nouveau mot de passe doit contenir au moins 6 caractères'], 400);
        }

        $user = $this->getUser();
        if (!$user) {
            return new JsonResponse(['error' => 'Utilisateur non authentifié'], 401);
        }

        // Vérifier l'ancien mot de passe
        if (!$passwordHasher->isPasswordValid($user, $data['currentPassword'])) {
            return new JsonResponse(['error' => 'Mot de passe actuel incorrect'], 400);
        }

        // Définir le nouveau mot de passe
        $hashedPassword = $passwordHasher->hashPassword($user, $data['newPassword']);
        $user->setPassword($hashedPassword);

        $this->userRepository->save($user, true);

        return new JsonResponse(['message' => 'Mot de passe changé avec succès']);
    }

    #[Route('/api/create-admin', name: 'api_create_admin', methods: ['POST'])]
    public function createAdmin(Request $request, UserPasswordHasherInterface $passwordHasher): JsonResponse
    {
        // Cette route est accessible uniquement s'il n'y a aucun admin
        $adminCount = $this->userRepository->countAdmins();
        if ($adminCount > 0) {
            return new JsonResponse(['error' => 'Un administrateur existe déjà'], 403);
        }

        $data = json_decode($request->getContent(), true);
        if (!isset($data['username']) || !isset($data['password'])) {
            return new JsonResponse(['error' => 'Nom d\'utilisateur et mot de passe requis'], 400);
        }

        if (strlen($data['password']) < 6) {
            return new JsonResponse(['error' => 'Le mot de passe doit contenir au moins 6 caractères'], 400);
        }

        // Vérifier si le nom d'utilisateur existe déjà
        $existingUser = $this->userRepository->findByUsername($data['username']);
        if ($existingUser) {
            return new JsonResponse(['error' => 'Ce nom d\'utilisateur existe déjà'], 409);
        }

        $user = new User();
        $user->setUsername($data['username']);
        $user->setRoles(['ROLE_ADMIN']);
        
        $hashedPassword = $passwordHasher->hashPassword($user, $data['password']);
        $user->setPassword($hashedPassword);

        $this->userRepository->save($user, true);

        return new JsonResponse([
            'message' => 'Administrateur créé avec succès',
            'username' => $user->getUsername()
        ], 201);
    }
}