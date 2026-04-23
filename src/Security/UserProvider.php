<?php

namespace App\Security;

use App\Entity\Client;
use App\Entity\Delivery;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Security\Core\Exception\UnsupportedUserException;
use Symfony\Component\Security\Core\Exception\UserNotFoundException;
use Symfony\Component\Security\Core\User\InMemoryUser;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\PasswordUpgraderInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Core\User\UserProviderInterface;

readonly class UserProvider implements UserProviderInterface, PasswordUpgraderInterface
{
    public function __construct(
        private  EntityManagerInterface $entityManager,
        private  string $adminEmail = 'admin@gmail.com',
        private  string $adminPasswordHash = '$2y$13$fFOH8l6PrC7VyhnGz.Spru5Da7J3LlbYjY2aO9wilM8wNMyVPTUhe' // "admin123"
    ) {}

    public function loadUserByIdentifier(string $identifier): UserInterface
    {
        // 1) Hardcoded ADMIN by email
        if (strcasecmp($identifier, $this->adminEmail) === 0) {
            return new InMemoryUser($this->adminEmail, $this->adminPasswordHash, ['ROLE_ADMIN']);
        }


        // 2) Client by email
        $client = $this->entityManager->getRepository(Client::class)->findOneBy(['email' => $identifier]);
        if ($client) {
            return $client;
        }

        // 3) Delivery by email
        $delivery = $this->entityManager->getRepository(Delivery::class)->findOneBy(['email' => $identifier]);
        if ($delivery) {
            return $delivery;
        }

        throw new UserNotFoundException(sprintf('User "%s" does not exist.', $identifier));
    }

    public function refreshUser(UserInterface $user): UserInterface
    {

        if ($user instanceof InMemoryUser && $user->getUserIdentifier() === $this->adminEmail) {
            return $user;
        }

        // DB-backed users
        if (!$user instanceof Client && !$user instanceof Delivery) {
            throw new UnsupportedUserException(sprintf('Invalid user class "%s".', get_class($user)));
        }

        $reloadedUser = $this->entityManager->getRepository(get_class($user))->find($user->getId());

        if (null === $reloadedUser) {
            throw new UserNotFoundException(sprintf('User with ID "%s" could not be reloaded.', $user->getId()));
        }

        return $reloadedUser;
    }

    public function supportsClass(string $class): bool
    {
        return is_a($class, Client::class, true)
            || is_a($class, Delivery::class, true)
            || is_a($class, InMemoryUser::class, true);
    }

    public function upgradePassword(PasswordAuthenticatedUserInterface $user, string $newHashedPassword): void
    {
        // Skip upgrading for in-memory admin
        if ($user instanceof InMemoryUser) {
            return;
        }

        if (!$user instanceof Client && !$user instanceof Delivery) {
            throw new UnsupportedUserException(sprintf('Invalid user class "%s".', get_class($user)));
        }

        $user->setPassword($newHashedPassword);
        $this->entityManager->persist($user);
        $this->entityManager->flush();
    }
}
