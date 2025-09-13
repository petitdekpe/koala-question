<?php

namespace App\Repository;

use App\Entity\Question;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Question>
 */
class QuestionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Question::class);
    }

    /**
     * Trouve la question du jour
     */
    public function findTodayQuestion(): ?Question
    {
        $today = new \DateTime();
        
        return $this->createQueryBuilder('q')
            ->andWhere('q.date = :today')
            ->setParameter('today', $today->format('Y-m-d'))
            ->getQuery()
            ->getOneOrNullResult();
    }

    /**
     * Trouve la question pour une date donnée
     */
    public function findByDate(\DateTimeInterface $date): ?Question
    {
        return $this->createQueryBuilder('q')
            ->andWhere('q.date = :date')
            ->setParameter('date', $date->format('Y-m-d'))
            ->getQuery()
            ->getOneOrNullResult();
    }

    /**
     * Récupère toutes les questions triées par date décroissante
     */
    public function findAllOrderedByDate(): array
    {
        return $this->createQueryBuilder('q')
            ->orderBy('q.date', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Compte le nombre de questions pour une date donnée
     */
    public function countByDate(\DateTimeInterface $date): int
    {
        return $this->createQueryBuilder('q')
            ->select('COUNT(q.id)')
            ->andWhere('q.date = :date')
            ->setParameter('date', $date->format('Y-m-d'))
            ->getQuery()
            ->getSingleScalarResult();
    }

    /**
     * Trouve les questions pour une plage de dates
     */
    public function findByDateRange(\DateTimeInterface $startDate, \DateTimeInterface $endDate): array
    {
        return $this->createQueryBuilder('q')
            ->andWhere('q.date BETWEEN :start_date AND :end_date')
            ->setParameter('start_date', $startDate->format('Y-m-d'))
            ->setParameter('end_date', $endDate->format('Y-m-d'))
            ->orderBy('q.date', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Supprime une question par son ID
     */
    public function remove(Question $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    /**
     * Sauvegarde une question
     */
    public function save(Question $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }
}