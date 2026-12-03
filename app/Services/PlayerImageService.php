<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PlayerImageService
{
    /**
     * Максимальный размер загружаемого файла в килобайтах.
     * Согласован с типовым значением upload_max_filesize = 2M.
     */
    public const MAX_KILOBYTES = 2048;

    /**
     * Карточка в списке имеет высоту 180/240 px, детальная страница — около 600 px.
     * 800 px достаточно для качественного отображения на экранах с высокой плотностью.
     */
    private const MAX_WIDTH = 800;

    private const MAX_HEIGHT = 800;

    private const JPEG_QUALITY = 85;

    private const PNG_COMPRESSION = 6;

    private static ?string $imageMagickBinary = null;

    private static bool $imageMagickChecked = false;

    /**
     * Форматы, которые сервер действительно умеет обрабатывать.
     *
     * @return list<string>
     */
    public function allowedExtensions(): array
    {
        $extensions = [];

        foreach ([
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'webp' => 'image/webp',
        ] as $extension => $mime) {
            if ($this->driverFor($mime) !== null) {
                $extensions[] = $extension;
            }
        }

        return $extensions;
    }

    /**
     * Сохраняет изображение в storage/app/public/players и возвращает имя файла.
     */
    public function store(UploadedFile $file): string
    {
        $mime = (string) $file->getMimeType();
        $extension = $this->extensionForMime($mime);
        $driver = $this->driverFor($mime);

        if ($extension === null || $driver === null) {
            throw ValidationException::withMessages([
                'image' => 'Неподдерживаемый формат изображения.',
            ]);
        }

        $imageInfo = @getimagesize($file->getRealPath());

        if ($imageInfo === false) {
            throw ValidationException::withMessages([
                'image' => 'Не удалось прочитать изображение.',
            ]);
        }

        [$width, $height] = $this->targetSize($imageInfo[0], $imageInfo[1]);

        // GD не умеет сохранять анимированные GIF, поэтому при резервном
        // GD-драйвере GIF превращается в статичный PNG.
        $outputExtension = $driver === 'gd' && $extension === 'gif' ? 'png' : $extension;
        $filename = Str::uuid()->toString().'.'.$outputExtension;

        Storage::disk('public')->makeDirectory('players');
        $destination = Storage::disk('public')->path('players/'.$filename);

        try {
            match ($driver) {
                'imagick' => $this->processWithImagick($file, $outputExtension, $width, $height, $destination),
                'cli' => $this->processWithImageMagick($file, $outputExtension, $width, $height, $destination),
                'gd' => $this->processWithGd($file, $mime, $width, $height, $destination),
            };
        } catch (\Throwable $exception) {
            @unlink($destination);
            report($exception);

            throw ValidationException::withMessages([
                'image' => 'Не удалось обработать изображение.',
            ]);
        }

        if (! is_file($destination)) {
            throw ValidationException::withMessages([
                'image' => 'Не удалось сохранить изображение.',
            ]);
        }

        return $filename;
    }

    /**
     * Удаляет изображение по имени файла. basename() защищает от старого
     * формата хранения, когда в БД мог попасть путь вида players/foo.jpg.
     */
    public function delete(?string $filename): void
    {
        if (! $filename) {
            return;
        }

        Storage::disk('public')->delete('players/'.basename($filename));
    }

    private function extensionForMime(string $mime): ?string
    {
        return match ($mime) {
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/gif' => 'gif',
            'image/webp' => 'webp',
            default => null,
        };
    }

    /**
     * @return array{0: int, 1: int}
     */
    private function targetSize(int $width, int $height): array
    {
        $scale = min(1, self::MAX_WIDTH / $width, self::MAX_HEIGHT / $height);

        return [
            max(1, (int) round($width * $scale)),
            max(1, (int) round($height * $scale)),
        ];
    }

    private function driverFor(string $mime): ?string
    {
        if (! in_array($mime, ['image/jpeg', 'image/png', 'image/gif', 'image/webp'], true)) {
            return null;
        }

        // Для GIF предпочитаем ImageMagick, чтобы не потерять анимацию.
        if ($mime === 'image/gif' && $this->imageMagickBinary() !== null) {
            return 'cli';
        }

        if ($this->gdSupports($mime)) {
            return 'gd';
        }

        if (extension_loaded('imagick')) {
            return 'imagick';
        }

        if ($this->imageMagickBinary() !== null) {
            return 'cli';
        }

        return null;
    }

    private function gdSupports(string $mime): bool
    {
        return match ($mime) {
            'image/jpeg' => function_exists('imagecreatefromjpeg'),
            'image/png' => function_exists('imagecreatefrompng'),
            'image/gif' => function_exists('imagecreatefromgif'),
            'image/webp' => function_exists('imagecreatefromwebp'),
            default => false,
        };
    }

    private function processWithGd(UploadedFile $file, string $mime, int $width, int $height, string $destination): void
    {
        $path = $file->getRealPath();

        $source = match ($mime) {
            'image/jpeg' => imagecreatefromjpeg($path),
            'image/png' => imagecreatefrompng($path),
            'image/gif' => imagecreatefromgif($path),
            'image/webp' => imagecreatefromwebp($path),
        };

        if ($source === false) {
            throw new \RuntimeException('GD не смог прочитать изображение.');
        }

        $target = imagecreatetruecolor($width, $height);

        if ($target === false) {
            imagedestroy($source);

            throw new \RuntimeException('GD не смог создать изображение.');
        }

        imagealphablending($target, false);
        imagesavealpha($target, true);
        $transparent = imagecolorallocatealpha($target, 0, 0, 0, 127);
        imagefill($target, 0, 0, $transparent);

        imagecopyresampled(
            $target,
            $source,
            0, 0, 0, 0,
            $width, $height,
            imagesx($source), imagesy($source)
        );

        $saved = match ($mime) {
            'image/jpeg' => imagejpeg($target, $destination, self::JPEG_QUALITY),
            'image/png', 'image/gif' => imagepng($target, $destination, self::PNG_COMPRESSION),
            'image/webp' => imagewebp($target, $destination, self::JPEG_QUALITY),
        };

        imagedestroy($source);
        imagedestroy($target);

        if (! $saved) {
            throw new \RuntimeException('GD не смог сохранить изображение.');
        }
    }

    private function processWithImagick(UploadedFile $file, string $extension, int $width, int $height, string $destination): void
    {
        $image = new \Imagick($file->getRealPath());

        try {
            if (method_exists($image, 'autoOrientImage')) {
                $image->autoOrientImage();
            }

            $image->resizeImage($width, $height, \Imagick::FILTER_LANCZOS, 1);
            $image->stripImage();

            if (in_array($extension, ['jpg', 'webp'], true)) {
                $image->setImageCompressionQuality(self::JPEG_QUALITY);
            }

            $image->writeImage($destination);
        } finally {
            $image->clear();
            $image->destroy();
        }
    }

    private function processWithImageMagick(UploadedFile $file, string $extension, int $width, int $height, string $destination): void
    {
        $binary = $this->imageMagickBinary();

        if ($binary === null) {
            throw new \RuntimeException('ImageMagick недоступен.');
        }

        $coalesce = $extension === 'gif' ? ' -coalesce' : '';
        $optimize = $extension === 'gif' ? ' -layers optimize' : '';
        $quality = in_array($extension, ['jpg', 'webp'], true) ? ' -quality '.self::JPEG_QUALITY : '';

        $command = sprintf(
            '%s %s%s -auto-orient -resize %dx%d -strip%s%s %s 2>&1',
            $binary,
            escapeshellarg($file->getRealPath()),
            $coalesce,
            $width,
            $height,
            $optimize,
            $quality,
            escapeshellarg($destination)
        );

        exec($command, $output, $status);

        if ($status !== 0 || ! is_file($destination)) {
            throw new \RuntimeException('ImageMagick не смог обработать изображение: '.implode(' ', $output));
        }
    }

    private function imageMagickBinary(): ?string
    {
        if (self::$imageMagickChecked) {
            return self::$imageMagickBinary;
        }

        self::$imageMagickChecked = true;

        if (! function_exists('shell_exec') || ! function_exists('exec')) {
            return null;
        }

        $output = @shell_exec('magick -version 2>&1');

        if (is_string($output) && str_contains($output, 'ImageMagick')) {
            self::$imageMagickBinary = 'magick';
        }

        return self::$imageMagickBinary;
    }
}
