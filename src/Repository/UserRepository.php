<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\User;
use Doctrine\DBAL\Types\Types;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Security\Core\Exception\UnsupportedUserException;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\PasswordUpgraderInterface;

/**
 * @extends ServiceEntityRepository<User>
 */
class UserRepository extends ServiceEntityRepository implements PasswordUpgraderInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, User::class);
    }

    /**
     * @param array{usernameKey: string, id: ?int} $criteria
     * @return list<array{id: int|string}>
     */
    public function findConflictingUsername(array $criteria): array
    {
        $connection = $this->getEntityManager()->getConnection();
        $query = $connection->createQueryBuilder()
            ->select('id')
            ->from('"user"')
            ->where('username_key = :username')
            ->setParameter('username', $criteria['usernameKey'])
            ->setMaxResults(1);

        if ($criteria['id'] !== null) {
            $query->andWhere('id <> :id')->setParameter('id', $criteria['id']);
        }

        return $query->fetchAllAssociative();
    }

    public function findRegistrationConflict(User $user): ?string
    {
        if ($this->findConflictingUsername(['usernameKey' => $user->getUsernameKey(), 'id' => null]) !== []) {
            return 'username';
        }

        $registeredEmail = $this->getEntityManager()->getConnection()->fetchOne(
            'SELECT 1 FROM "user" WHERE email = ?',
            [$user->getEmail()],
        );

        return $registeredEmail === false ? null : 'email';
    }

    /** @param array{mass?: array{value: ?string, date: ?string}, height?: string, goal?: string} $expected */
    public function updateProfile(User $user, User $profile, bool $rename, array $expected): bool
    {
        if (!$rename && $expected === []) {
            return true;
        }

        $update = $this->createQueryBuilder('u')
            ->update()
            ->where('u.id = :id')
            ->setParameter('id', $user->getId());

        if ($rename) {
            $update
                ->set('u.username', ':username')
                ->set('u.usernameKey', ':usernameKey')
                ->setParameter('username', $profile->getUsername())
                ->setParameter('usernameKey', $profile->getUsernameKey());
        }
        if (isset($expected['mass'])) {
            $update
                ->set('u.bodyMassKg', ':mass')
                ->set('u.bodyMassMeasuredOn', 'NULL')
                ->andWhere('u.bodyMassKg = :previousMass OR (u.bodyMassKg IS NULL AND :previousMass IS NULL)')
                ->andWhere('u.bodyMassMeasuredOn = :previousDate OR (u.bodyMassMeasuredOn IS NULL AND :previousDate IS NULL)')
                ->setParameter('mass', $profile->getBodyMassKg())
                ->setParameter('previousMass', $expected['mass']['value'])
                ->setParameter('previousDate', $expected['mass']['date']);
        }
        if (isset($expected['height'])) {
            $update
                ->set('u.heightCm', ':height')
                ->andWhere('u.heightCm = :previousHeight OR (u.heightCm IS NULL AND :previousHeight IS NULL)')
                ->setParameter('height', $profile->getHeightCm())
                ->setParameter('previousHeight', $expected['height'] === '' ? null : $expected['height']);
        }
        if (isset($expected['goal'])) {
            $update
                ->set('u.profileGoal', ':goal')
                ->andWhere('u.profileGoal = :previousGoal OR (u.profileGoal IS NULL AND :previousGoal IS NULL)')
                ->setParameter('goal', $profile->getProfileGoal())
                ->setParameter('previousGoal', $expected['goal'] === '' ? null : $expected['goal']);
        }

        return $update->getQuery()->execute() === 1;
    }

    public function recordBodyMass(User $user, string $value, \DateTimeImmutable $date): void
    {
        $this->createQueryBuilder('u')
            ->update()
            ->set('u.bodyMassKg', ':value')
            ->set('u.bodyMassMeasuredOn', ':date')
            ->where('u.id = :id')
            ->andWhere('u.bodyMassMeasuredOn IS NULL OR u.bodyMassMeasuredOn <= :date')
            ->setParameter('value', $value)
            ->setParameter('date', $date, Types::DATE_IMMUTABLE)
            ->setParameter('id', $user->getId())
            ->getQuery()
            ->execute();
    }

    /** @return iterable<User> */
    public function legacyAvatarOwners(): iterable
    {
        return $this->createQueryBuilder('u')
            ->where('u.avatarKey LIKE :prefix')
            ->setParameter('prefix', 'legacy_%')
            ->getQuery()
            ->toIterable();
    }

    /** Automatyczne podbijanie hasha, gdy zmieni się algorytm "auto". */
    public function upgradePassword(PasswordAuthenticatedUserInterface $user, string $newHashedPassword): void
    {
        if (!$user instanceof User) {
            throw new UnsupportedUserException(sprintf('Instances of "%s" are not supported.', $user::class));
        }

        $user->setPassword($newHashedPassword);
        $this->getEntityManager()->persist($user);
        $this->getEntityManager()->flush();
    }
}
