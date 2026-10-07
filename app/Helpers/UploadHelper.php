<?php

namespace app\Helpers;

class UploadHelper
{
    public static function processImage($file, $uploadDir)
    {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        // Validate MIME type
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        $allowedMimes = ['image/jpeg', 'image/png', 'image/webp'];
        if (!in_array($mime, $allowedMimes)) {
            return null;
        }

        // Standardize on webp, similar to Job proofs
        $fileName = uniqid() . '.webp';
        $destination = $uploadDir . '/' . $fileName;

        // Convert using GD
        $info = getimagesize($file['tmp_name']);
        if ($info === false) return null;

        $image = null;
        if ($info[2] == IMAGETYPE_JPEG) {
            $image = imagecreatefromjpeg($file['tmp_name']);
        } elseif ($info[2] == IMAGETYPE_PNG) {
            $image = imagecreatefrompng($file['tmp_name']);
        } elseif ($info[2] == IMAGETYPE_WEBP) {
            $image = imagecreatefromwebp($file['tmp_name']);
        }

        if ($image) {
            $success = imagewebp($image, $destination, 80);
            imagedestroy($image);
            if ($success) {
                return ltrim(str_replace(ROOT_DIR, '', $destination), '/');
            }
        }

        return null;
    }
}
