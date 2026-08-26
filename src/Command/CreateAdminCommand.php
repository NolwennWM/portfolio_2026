<?php

namespace App\Command;

use App\Entity\Admin;
use App\Repository\AdminRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[AsCommand(
    name: 'app:create-admin',
    description: 'Creates an administrator account.',
)]
/**
 * Creates an administrator without exposing a public registration endpoint.
 *
 * This command must only be run from a trusted environment with access to the
 * application container and database.
 */
final class CreateAdminCommand extends Command
{
    public function __construct(
        private readonly AdminRepository $adminRepository,
        private readonly EntityManagerInterface $entityManager,
        private readonly UserPasswordHasherInterface $passwordHasher,
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $email = $io->ask('Email address', validator: function (string $email): string {
            // Store a canonical email address so case variants cannot create duplicates.
            $email = mb_strtolower(trim($email));

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                throw new \InvalidArgumentException('Enter a valid email address.');
            }

            if ($this->adminRepository->findOneBy(['email' => $email])) {
                throw new \InvalidArgumentException('An administrator already uses this email address.');
            }

            return $email;
        });
        $password = $io->askHidden('Password', validator: function (string $password): string {
            if (mb_strlen($password) < 12) {
                throw new \InvalidArgumentException('The password must contain at least 12 characters.');
            }

            return $password;
        });
        $passwordConfirmation = $io->askHidden('Confirm password');

        if ($password !== $passwordConfirmation) {
            $io->error('The passwords do not match.');

            return Command::FAILURE;
        }

        $admin = new Admin();
        $admin->setEmail($email);
        $admin->setRoles(['ROLE_ADMIN']);
        // Never persist the plain-text password: delegate hashing to Symfony's configured hasher.
        $admin->setPassword($this->passwordHasher->hashPassword($admin, $password));

        $this->entityManager->persist($admin);
        $this->entityManager->flush();

        $io->success(sprintf('Administrator account created for %s.', $email));

        return Command::SUCCESS;
    }
}
