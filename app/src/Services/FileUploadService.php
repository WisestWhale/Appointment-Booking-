<?php
namespace App\Services;

class FileUploadService
{
    private const ALLOWED_MIME_TYPES = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
    private const MAX_SIZE_BYTES     = 5 * 1024 * 1024; // 5 MB
    private const EXT_MAP            = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
        'image/gif'  => 'gif',
    ];

    public function __construct(private string $uploadDir)
    {
        if (!is_dir($this->uploadDir)) {
            mkdir($this->uploadDir, 0755, true);
        }
    }

    /**
     * Handle an uploaded file from $_FILES.
     *
     * @param  array       $file  A single entry from $_FILES (e.g. $_FILES['device_photo'])
     * @return string|null        The stored filename, or null if no file was uploaded
     * @throws \RuntimeException  On invalid type or size
     */
    public function handleUpload(array $file): ?string
    {
        if (empty($file['tmp_name'])) {
            return null;
        }

        $mime = mime_content_type($file['tmp_name']);

        if (!in_array($mime, self::ALLOWED_MIME_TYPES, true)) {
            throw new \RuntimeException('Invalid file type. Only JPEG, PNG, WebP and GIF images are allowed.');
        }

        if ($file['size'] > self::MAX_SIZE_BYTES) {
            throw new \RuntimeException('File is too large. Maximum size is 5 MB.');
        }

        $ext      = self::EXT_MAP[$mime];
        $filename = uniqid('photo_', true) . '.' . $ext;
        $destPath = $this->uploadDir . $filename;

        if (!move_uploaded_file($file['tmp_name'], $destPath)) {
            throw new \RuntimeException('Failed to save uploaded file.');
        }

        return $filename;
    }
}
