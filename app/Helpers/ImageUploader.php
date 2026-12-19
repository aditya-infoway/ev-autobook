<?php

namespace App\Helpers;

use Illuminate\Http\UploadedFile;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class ImageUploader
{
    // Poore software me ek hi size (yahan change karoge to sab jagah change ho jayega)
    const WIDTH   = 800;
    const HEIGHT  = 600;
    const QUALITY = 80;

    /**
     * Image ho to resize karke save karo, PDF ho to jaisa hai waisa save karo.
     *
     * @param UploadedFile $file
     * @param string $folder   e.g. 'upload/account'
     * @param string $prefix   e.g. 'pan'
     * @return string          DB me store hone wala relative path (folder/filename)
     */
    public static function store(UploadedFile $file, string $folder, string $prefix = ''): string
    {
        $destination = public_path($folder);

        if (!file_exists($destination)) {
            mkdir($destination, 0755, true);
        }

        $extension = strtolower($file->getClientOriginalExtension());
        $baseName  = time() . '_' . ($prefix ? $prefix . '_' : '') . uniqid();

        // ---------- PDF: koi change nahi ----------
        if ($extension === 'pdf' || $file->getMimeType() === 'application/pdf') {
            $filename = $baseName . '.pdf';
            $file->move($destination, $filename);
            return trim($folder, '/') . '/' . $filename;
        }

        // ---------- IMAGE: resize + compress ----------
        $manager = new ImageManager(new Driver());
        $image   = $manager->read($file->getRealPath());

        // Fixed size (WIDTH x HEIGHT) - crop karke fit karega, aspect ratio bigadta nahi
        // $image->cover(self::WIDTH, self::HEIGHT);
        $image->scaleDown(self::WIDTH, self::HEIGHT);

        // Output format decide
        if ($extension === 'png') {
            $filename = $baseName . '.png';
            $image->toPng()->save($destination . '/' . $filename);
        } elseif ($extension === 'webp') {
            $filename = $baseName . '.webp';
            $image->toWebp(self::QUALITY)->save($destination . '/' . $filename);
        } else {
            $filename = $baseName . '.jpg';
            $image->toJpeg(self::QUALITY)->save($destination . '/' . $filename);
        }

        return trim($folder, '/') . '/' . $filename;
    }

    /**
     * Purani file delete karne ke liye (safe)
     */
    public static function delete(?string $relativePath): void
    {
        if ($relativePath && file_exists(public_path($relativePath))) {
            @unlink(public_path($relativePath));
        }
    }

    /**
     * Base64 string se image resize karke save karo. PDF ho to jaisa hai waisa save.
     *
     * @param string $base64String  e.g. "data:image/png;base64,iVBOR..."
     * @param string $folder        e.g. 'upload/vehicle_purchase'
     * @param string $prefix
     * @return string               sirf filename (folder ke bina)
     */
    public static function storeBase64(string $base64String, string $folder, string $prefix = ''): string
    {
        $destination = public_path($folder);

        if (!file_exists($destination)) {
            mkdir($destination, 0755, true);
        }

        // Extension nikalo (image ya pdf)
        $extension = 'jpg';
        if (preg_match('/^data:(image\/(\w+)|application\/(pdf));base64,/', $base64String, $m)) {
            if (!empty($m[3])) {
                $extension = 'pdf';
            } elseif (!empty($m[2])) {
                $extension = strtolower($m[2]);
            }
        }

        $binary   = base64_decode(preg_replace('/^data:[^;]+;base64,/', '', $base64String));
        $baseName = time() . '_' . ($prefix ? $prefix . '_' : '') . uniqid();

        // ---------- PDF: koi change nahi ----------
        if ($extension === 'pdf') {
            $filename = $baseName . '.pdf';
            file_put_contents($destination . '/' . $filename, $binary);
            return $filename;
        }

        // ---------- IMAGE: resize + compress ----------
        $manager = new ImageManager(new Driver());
        $image   = $manager->read($binary);
        // $image->cover(self::WIDTH, self::HEIGHT);
        $image->scaleDown(self::WIDTH, self::HEIGHT);

        if ($extension === 'png') {
            $filename = $baseName . '.png';
            $image->toPng()->save($destination . '/' . $filename);
        } elseif ($extension === 'webp') {
            $filename = $baseName . '.webp';
            $image->toWebp(self::QUALITY)->save($destination . '/' . $filename);
        } else {
            $filename = $baseName . '.jpg';
            $image->toJpeg(self::QUALITY)->save($destination . '/' . $filename);
        }

        return $filename;
    }
}