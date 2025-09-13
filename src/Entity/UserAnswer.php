<?php

namespace App\Entity;

use App\Repository\UserAnswerRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: UserAnswerRepository::class)]
#[ORM\Table(name: 'user_answers')]
#[ORM\UniqueConstraint(name: 'unique_user_date', columns: ['user_ip', 'question_date'])]
class UserAnswer
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 45)]
    private ?string $userIp = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTimeInterface $questionDate = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $answeredAt = null;

    #[ORM\Column]
    private ?bool $isCorrect = null;

    #[ORM\Column]
    private ?int $attempts = null;

    public function __construct()
    {
        $this->answeredAt = new \DateTime();
        $this->attempts = 1;
        $this->isCorrect = false;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUserIp(): ?string
    {
        return $this->userIp;
    }

    public function setUserIp(string $userIp): static
    {
        $this->userIp = $userIp;

        return $this;
    }

    public function getQuestionDate(): ?\DateTimeInterface
    {
        return $this->questionDate;
    }

    public function setQuestionDate(\DateTimeInterface $questionDate): static
    {
        $this->questionDate = $questionDate;

        return $this;
    }

    public function getAnsweredAt(): ?\DateTimeInterface
    {
        return $this->answeredAt;
    }

    public function setAnsweredAt(\DateTimeInterface $answeredAt): static
    {
        $this->answeredAt = $answeredAt;

        return $this;
    }

    public function isCorrect(): ?bool
    {
        return $this->isCorrect;
    }

    public function setCorrect(bool $isCorrect): static
    {
        $this->isCorrect = $isCorrect;

        return $this;
    }

    public function getAttempts(): ?int
    {
        return $this->attempts;
    }

    public function setAttempts(int $attempts): static
    {
        $this->attempts = $attempts;

        return $this;
    }

    public function incrementAttempts(): static
    {
        $this->attempts++;
        return $this;
    }

    /**
     * Retourne la date de la question au format string YYYY-MM-DD
     */
    public function getQuestionDateString(): string
    {
        return $this->questionDate ? $this->questionDate->format('Y-m-d') : '';
    }
}