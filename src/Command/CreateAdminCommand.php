<?php

namespace App\Command;

use App\Entity\User;
use App\Repository\UserRepository;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[AsCommand(
    name: 'app:create-admin',
    description: 'Créer un utilisateur administrateur'
)]
class CreateAdminCommand extends Command
{
    public function __construct(
        private UserRepository $userRepository,
        private UserPasswordHasherInterface $passwordHasher
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addArgument('username', InputArgument::OPTIONAL, 'Nom d\'utilisateur de l\'administrateur')
            ->addArgument('password', InputArgument::OPTIONAL, 'Mot de passe de l\'administrateur');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $username = $input->getArgument('username');
        $password = $input->getArgument('password');

        // Si les arguments ne sont pas fournis, les demander de manière interactive
        if (!$username) {
            $username = $io->ask('Nom d\'utilisateur de l\'administrateur', 'admin');
        }

        if (!$password) {
            $password = $io->askHidden('Mot de passe de l\'administrateur (minimum 6 caractères)');
            
            if (strlen($password) < 6) {
                $io->error('Le mot de passe doit contenir au moins 6 caractères.');
                return Command::FAILURE;
            }
        }

        // Vérifier si l'utilisateur existe déjà
        $existingUser = $this->userRepository->findByUsername($username);
        if ($existingUser) {
            $io->error(sprintf('L\'utilisateur "%s" existe déjà.', $username));
            return Command::FAILURE;
        }

        // Créer le nouvel administrateur
        $user = new User();
        $user->setUsername($username);
        $user->setRoles(['ROLE_ADMIN']);

        // Hasher le mot de passe
        $hashedPassword = $this->passwordHasher->hashPassword($user, $password);
        $user->setPassword($hashedPassword);

        // Sauvegarder en base
        $this->userRepository->save($user, true);

        $io->success(sprintf('Administrateur "%s" créé avec succès !', $username));
        $io->note([
            'Vous pouvez maintenant vous connecter avec ces identifiants :',
            sprintf('- Nom d\'utilisateur : %s', $username),
            '- Mot de passe : [celui que vous venez de saisir]',
            '',
            'URL de connexion : /admin/login'
        ]);

        return Command::SUCCESS;
    }
}