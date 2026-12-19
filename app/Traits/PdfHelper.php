<?php

namespace App\Traits;
use Illuminate\Support\Facades\Log;

trait PdfHelper
{
    protected function logoBase64($logoImages)
    {
        // Agar DB me pehle se full URL (http://...) stored hai to sirf filename nikalo
        if (!empty($logoImages) && (str_starts_with($logoImages, 'http://') || str_starts_with($logoImages, 'https://'))) {
            $logoImages = basename(parse_url($logoImages, PHP_URL_PATH));
        }

        $path = !empty($logoImages)
            ? public_path('company_logo/' . $logoImages)
            : public_path('company_logo/default.jpg');

        if (!file_exists($path)) {
            \Illuminate\Support\Facades\Log::warning('PDF Logo file not found: ' . $path);
            return '';
        }

        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $ext = in_array($ext, ['jpg']) ? 'jpeg' : $ext;

        $data = @file_get_contents($path);
        if ($data === false) {
            \Illuminate\Support\Facades\Log::warning('PDF Logo file read failed: ' . $path);
            return '';
        }

        return 'data:image/' . $ext . ';base64,' . base64_encode($data);
    }

    protected function pdfOptions($pdf)
    {
        return $pdf->setPaper('a4')
            ->setOptions([
                'isHtml5ParserEnabled'    => true,
                'isRemoteEnabled'         => true,   // ✅ base64 image ke liye zaroori
                'defaultFont'             => 'DejaVu Sans',
                'isFontSubsettingEnabled' => true,
                'dpi'                     => 96,
                'chroot'                  => public_path(), // security: sirf public folder tak access
            ]);
    }

    /**
     * Image ko resize + base64 karke DomPDF ke liye ready karta hai.
     * public folder ka relative path do (e.g. 'company_logo/a.jpg' ya DB me stored path).
     *
     * @return array|null ['src' => ..., 'width' => ..., 'height' => ...]
     */
    protected function pdfImage($imagePath, $boxW = 300, $boxH = 220, $scale = 2)
    {
        if (empty($imagePath)) {
            return null;
        }

        // Full URL stored ho to sirf path nikalo
        if (str_starts_with($imagePath, 'http://') || str_starts_with($imagePath, 'https://')) {
            $imagePath = parse_url($imagePath, PHP_URL_PATH);
        }

        $path = public_path(ltrim($imagePath, '/'));

        if (!is_file($path)) {
            Log::warning('PDF image not found: ' . $path);
            return null;
        }

        $raw = @file_get_contents($path);
        if ($raw === false) {
            return null;
        }

        $src = @imagecreatefromstring($raw);
        if (!$src) {
            return null;
        }

        // Mobile photos ka EXIF rotation (browser auto-rotate karta hai, GD nahi)
        if (function_exists('exif_read_data') && preg_match('/\.jpe?g$/i', $path)) {
            $exif = @exif_read_data($path);
            $orientation = $exif['Orientation'] ?? 1;

            if ($orientation == 3) {
                $src = imagerotate($src, 180, 0);
            } elseif ($orientation == 6) {
                $src = imagerotate($src, -90, 0);
            } elseif ($orientation == 8) {
                $src = imagerotate($src, 90, 0);
            }
        }

        $w = imagesx($src);
        $h = imagesy($src);

        // object-fit: contain jaisa size (box ke andar, ratio maintain)
        $ratio = min($boxW / $w, $boxH / $h, 1);
        $dispW = max(1, (int) round($w * $ratio));
        $dispH = max(1, (int) round($h * $ratio));

        // Actual pixels (file size chhoti rakhne ke liye, original se bade nahi)
        $dstW = min($w, $dispW * $scale);
        $dstH = min($h, $dispH * $scale);

        $dst = imagecreatetruecolor($dstW, $dstH);
        imagefill($dst, 0, 0, imagecolorallocate($dst, 255, 255, 255));
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $dstW, $dstH, $w, $h);

        ob_start();
        imagejpeg($dst, null, 75);
        $jpeg = ob_get_clean();

        imagedestroy($src);
        imagedestroy($dst);

        return [
            'src'    => 'data:image/jpeg;base64,' . base64_encode($jpeg),
            'width'  => $dispW,
            'height' => $dispH,
        ];
    }
}