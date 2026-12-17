<?php

declare(strict_types=1);

namespace App\Profile;

use App\Entity\User;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\HttpFoundation\File\UploadedFile;

final class ProfilePhotoStorage
{
    public function __construct(
        #[Autowire('%kernel.project_dir%/var/profile-photos/%kernel.environment%')]
        private readonly string $directory,
        private readonly Filesystem $filesystem,
    ) {
    }

    public function find(User $user): ?string
    {
        $path = $this->path($user);

        return $path !== null && is_file($path) ? $path : null;
    }

    public function save(User $user, UploadedFile $file): void
    {
        $size = @getimagesize($file->getPathname());
        if ($size === false
            || !in_array($size[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true)
            || $size[0] * $size[1] > 12_000_000
        ) {
            throw new \UnexpectedValueException('Invalid profile photo.');
        }

        $image = @imagecreatefromstring($file->getContent());
        if ($image === false) {
            throw new \UnexpectedValueException('Invalid profile photo.');
        }

        [$width, $height] = $size;
        $side = min($width, $height);
        $outputSide = min($side, 384);
        $output = imagecreatetruecolor($outputSide, $outputSide);
        imagefill($output, 0, 0, imagecolorallocate($output, 255, 255, 255));
        imagecopyresampled(
            $output, $image, 0, 0, intdiv($width - $side, 2), intdiv($height - $side, 2),
            $outputSide, $outputSide, $side, $side,
        );

        ob_start();
        try {
            imagejpeg($output, quality: 88);
            $jpeg = ob_get_contents();
        } finally {
            ob_end_clean();
        }

        if ($jpeg === false || $jpeg === '') {
            throw new \RuntimeException('Could not encode the profile photo.');
        }

        $path = $this->path($user);
        if ($path === null) {
            throw new \LogicException('The user account has no profile photo key.');
        }

        $this->filesystem->dumpFile($path, $jpeg);
    }

    public function importLegacy(User $user): bool
    {
        $target = $this->path($user);
        if ($target === null || !str_starts_with((string) $user->getAvatarKey(), 'legacy_') || is_file($target)) {
            return false;
        }

        $legacy = $this->directory.'/'.$user->getId().'.jpg';
        if (!is_file($legacy)) {
            return false;
        }

        // link() publishes the complete file and fails if an upload already created the target.
        if (@link($legacy, $target)) {
            return true;
        }

        clearstatcache(true, $target);
        if (is_file($target)) {
            return false;
        }

        throw new \RuntimeException(sprintf('Could not import the profile photo for account %d.', $user->getId()));
    }

    private function path(User $user): ?string
    {
        $key = $user->getAvatarKey();

        return $key !== null && preg_match('/\A(?:legacy_)?[a-f0-9]{32}\z/', $key)
            ? $this->directory.'/'.$key.'.jpg'
            : null;
    }
}
