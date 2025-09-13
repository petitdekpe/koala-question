<?php

namespace App\Repository;

use App\Entity\UserAnswer;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<UserAnswer>
 */
class UserAnswerRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, UserAnswer::class);
    }

    /**
     * Vérifie si un utilisateur (IP) a déjà répondu pour une date donnée
     */
    public function hasAnsweredToday(string $userIp, \DateTimeInterface $date = null): ?UserAnswer
    {
        $date = $date ?: new \DateTime();
        
        return $this->createQueryBuilder('ua')
            ->andWhere('ua.userIp = :ip')
            ->andWhere('ua.questionDate = :date')
            ->setParameter('ip', $userIp)
            ->setParameter('date', $date->format('Y-m-d'))
            ->getQuery()
            ->getOneOrNullResult();
    }

    /**
     * Crée une nouvelle réponse utilisateur ou met à jour une existante
     */
    public function createOrUpdateAnswer(
        string $userIp, 
        \DateTimeInterface $date, 
        bool $isCorrect = false,
        int $attempts = 1
    ): UserAnswer {
        $existingAnswer = $this->hasAnsweredToday($userIp, $date);
        
        if ($existingAnswer) {
            $existingAnswer->setCorrect($isCorrect);
            $existingAnswer->setAttempts($attempts);
            $existingAnswer->setAnsweredAt(new \DateTime());
            return $existingAnswer;
        }
        
        $userAnswer = new UserAnswer();
        $userAnswer->setUserIp($userIp);
        $userAnswer->setQuestionDate($date);
        $userAnswer->setCorrect($isCorrect);
        $userAnswer->setAttempts($attempts);
        
        return $userAnswer;
    }

    /**
     * Incrémente le nombre de tentatives pour un utilisateur
     */
    public function incrementAttempts(string $userIp, \DateTimeInterface $date = null): ?UserAnswer
    {
        $date = $date ?: new \DateTime();
        $userAnswer = $this->hasAnsweredToday($userIp, $date);
        
        if ($userAnswer) {
            $userAnswer->incrementAttempts();
            $this->getEntityManager()->flush();
        }
        
        return $userAnswer;
    }

    /**
     * Récupère les statistiques des réponses pour une date
     */
    public function getStatsForDate(\DateTimeInterface $date): array
    {
        $result = $this->createQueryBuilder('ua')
            ->select([
                'COUNT(ua.id) as total_answers',
                'SUM(CASE WHEN ua.isCorrect = 1 THEN 1 ELSE 0 END) as correct_answers',
                'AVG(ua.attempts) as avg_attempts'
            ])
            ->andWhere('ua.questionDate = :date')
            ->setParameter('date', $date->format('Y-m-d'))
            ->getQuery()
            ->getSingleResult();

        return [
            'total_answers' => (int)$result['total_answers'],
            'correct_answers' => (int)$result['correct_answers'],
            'wrong_answers' => (int)$result['total_answers'] - (int)$result['correct_answers'],
            'success_rate' => $result['total_answers'] > 0 
                ? round(((int)$result['correct_answers'] / (int)$result['total_answers']) * 100, 2)
                : 0,
            'avg_attempts' => round((float)$result['avg_attempts'], 2)
        ];
    }

    /**
     * Récupère toutes les réponses pour une date
     */
    public function findByDate(\DateTimeInterface $date): array
    {
        return $this->createQueryBuilder('ua')
            ->andWhere('ua.questionDate = :date')
            ->setParameter('date', $date->format('Y-m-d'))
            ->orderBy('ua.answeredAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Sauvegarde une réponse utilisateur
     */
    public function save(UserAnswer $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    /**
     * Supprime une réponse utilisateur
     */
    public function remove(UserAnswer $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }
}