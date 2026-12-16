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

    /** @param array{value: ?string, date: ?string}|null $expectedMass */
    public function updateProfile(User $user, User $profile, ?array $expectedMass): bool
    {
        $update = $this->createQueryBuilder('u')
            ->update()
            ->set('u.username', ':username')
            ->set('u.heightCm', ':height')
            ->set('u.profileGoal', ':goal')
            ->where('u.id = :id')
            ->setParameter('id', $user->getId())
            ->setParameter('username', $profile->getUsername())
            ->setParameter('height', $profile->getHeightCm())
            ->setParameter('goal', $profile->getProfileGoal());

        if ($expectedMass !== null) {
            $update
                ->set('u.bodyMassKg', ':mass')
                ->set('u.bodyMassMeasuredOn', 'NULL')
                ->andWhere('u.bodyMassKg = :previousMass OR (u.bodyMassKg IS NULL AND :previousMass IS NULL)')
                ->andWhere('u.bodyMassMeasuredOn = :previousDate OR (u.bodyMassMeasuredOn IS NULL AND :previousDate IS NULL)')
                ->setParameter('mass', $profile->getBodyMassKg())
                ->setParameter('previousMass', $expectedMass['value'])
                ->setParameter('previousDate', $expectedMass['date']);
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
