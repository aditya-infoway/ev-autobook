<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Symfony\Component\Process\Process;

class PolicyPreview
{
    public static function show(object $policy, string $downloadUrl)
    {
        $id = $policy->id;
        $disk = Storage::disk('local');
        abort_unless($disk->exists($policy->path), 404);
        $path = $disk->path($policy->path);
        $headers = ['Cache-Control' => 'private, no-store', 'X-Content-Type-Options' => 'nosniff'];
        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $inline = [
            'pdf' => 'application/pdf', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg',
            'png' => 'image/png', 'webp' => 'image/webp',
        ];
        if (isset($inline[$extension])) {
            return response()->file($path, $headers + ['Content-Type' => $inline[$extension],
                'Content-Disposition' => 'inline; filename="policy-'.$id.'.'.$extension.'"']);
        }

        $text = '';
        try {
            $process = new Process(['node', '--max-old-space-size=128',
                resource_path('js/policy-preview.cjs'), $path], base_path());
            $process->setTimeout(12);
            if ($process->run() === 0) {
                $text = trim($process->getOutput());
            }
        } catch (\Symfony\Component\Process\Exception\RuntimeException $exception) {
            report($exception);
        }
        return response()->view('employee.policy_preview', compact('policy', 'text', 'downloadUrl'), 200, $headers);
    }
}
