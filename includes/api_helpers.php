<?php
/*
 * Small helpers shared by the save endpoints in /api:
 * sending a JSON answer, refusing a bad request, and cleaning cooking steps.
 */
if (!function_exists('respond')) {

    function respond(int $status, array $payload): void
    {
        http_response_code($status);
        echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    function fail(string $message, int $status = 422): void
    {
        respond($status, ['ok' => false, 'error' => $message]);
    }

    /* Trim to N characters (works even if the mbstring extension is missing). */
    function limit(string $text, int $max): string
    {
        if (function_exists('mb_substr')) {
            return mb_substr($text, 0, $max);
        }
        return preg_match('/^.{0,' . $max . '}/su', $text, $m) ? $m[0] : substr($text, 0, $max);
    }

    /* Cleans a list of cooking steps: [{id, title, description, image}, ...] */
    function clean_steps($data): array
    {
        if (!is_array($data)) fail('Steps data is missing.');
        $steps = [];
        foreach ($data as $i => $step) {
            if (!is_array($step)) continue;
            $image = trim((string) ($step['image'] ?? ''));
            if ($image !== '') {
                if (preg_match('#^data:image/(jpeg|png|webp|gif);base64,(.+)$#s', $image, $m)) {
                    if (strlen($image) > 3 * 1024 * 1024 || base64_decode($m[2], true) === false) {
                        fail('Step ' . ($i + 1) . ' has an invalid or oversized image.');
                    }
                } elseif (!preg_match('#^(https?://|\.{0,2}/)?[\w\-./%]+\.(jpe?g|png|webp|gif)$#i', $image)) {
                    fail('Step ' . ($i + 1) . ' has an unsupported image reference.');
                }
            }
            $id = preg_replace('/[^a-zA-Z0-9_-]/', '', (string) ($step['id'] ?? ''));
            $steps[] = [
                'id'          => $id !== '' ? substr($id, 0, 64) : 'step-' . uniqid(),
                'title'       => limit(trim((string) ($step['title'] ?? '')), 120),
                'description' => limit((string) ($step['description'] ?? ''), 3000),
                'image'       => $image,
            ];
            if (count($steps) >= 100) break;
        }
        return $steps;
    }
}
