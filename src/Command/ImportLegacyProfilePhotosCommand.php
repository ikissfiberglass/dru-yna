<?php

declare(strict_types=1);

namespace App\Command;

use App\Profile\ProfilePhotoStorage;
use App\Repository\UserRepository;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:profile-photos:import-legacy',
    description: 'Import old profile photos from the directory associated with this database.',
)]
final class ImportLegacyProfilePhotosCommand extends Command
{
    public function __construct(
        private readonly UserRepository $users,
        private readonly ProfilePhotoStorage $photos,
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $imported = 0;
        foreach ($this->users->legacyAvatarOwners() as $user) {
            if ($this->photos->importLegacy($user)) {
                ++$imported;
            }
        }

        new SymfonyStyle($input, $output)->success(sprintf('Imported profile photos: %d.', $imported));

        return Command::SUCCESS;
    }
}
