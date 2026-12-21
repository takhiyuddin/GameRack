<?php

namespace App\Services;

use App\Models\Game;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Throwable;

class TranslationService
{
    public function translateGameIfNeeded(Game $game): bool
    {
        if ($game->source !== 'rawg' || app()->runningUnitTests()) {
            return false;
        }

        $sourceDescription = trim((string) ($game->description ?: $game->summary));
        if ($sourceDescription === '') {
            return false;
        }

        // Skip if already translated and cached in DB
        if (! empty($game->description_id) && ! empty($game->summary_id)) {
            return false;
        }

        // Skip auto-generated Indonesian placeholder strings
        if (
            str_contains($sourceDescription, 'Disinkronkan langsung dari RAWG')
            || str_contains($sourceDescription, 'disinkronkan dari katalog RAWG')
        ) {
            return false;
        }

        $cleanSource = Game::cleanDisplayText($sourceDescription);
        $translatedDescription = $this->translateToIndonesian($cleanSource);
        if (! $translatedDescription) {
            return false;
        }

        $translatedDescription = Game::cleanDisplayText($translatedDescription);
        $translatedSummary = Str::limit(
            preg_replace('/\s+/', ' ', trim($translatedDescription)),
            280
        );

        $game->update([
            'summary_id' => $translatedSummary,
            'description_id' => $translatedDescription,
        ]);

        return true;
    }

    public function translateToIndonesian(string $text): ?string
    {
        $text = trim($text);
        if ($text === '') {
            return null;
        }

        // Split by paragraphs to preserve formatting cleanly
        $paragraphs = preg_split("/\r?\n\s*\r?\n/", $text) ?: [$text];
        $chunks = [];
        $buffer = '';

        foreach ($paragraphs as $paragraph) {
            $paragraph = trim($paragraph);
            if ($paragraph === '') {
                continue;
            }

            if (mb_strlen($buffer) + mb_strlen($paragraph) + 2 > 1400 && $buffer !== '') {
                $chunks[] = $buffer;
                $buffer = $paragraph;
            } else {
                $buffer = $buffer === '' ? $paragraph : $buffer."\n\n".$paragraph;
            }
        }

        if ($buffer !== '') {
            $chunks[] = $buffer;
        }

        $translatedChunks = [];
        foreach ($chunks as $chunk) {
            $result = $this->translateChunk($chunk);
            if ($result === null) {
                return null;
            }
            $translatedChunks[] = $result;
        }

        return implode("\n\n", $translatedChunks);
    }

    protected function translateChunk(string $chunk): ?string
    {
        $endpoint = 'https://'.'translate.googleapis.com/translate_a/single';

        try {
            $response = Http::timeout(8)
                ->withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (compatible; GameRack/1.0)',
                ])
                ->get($endpoint, [
                    'client' => 'gtx',
                    'sl' => 'auto',
                    'tl' => 'id',
                    'dt' => 't',
                    'q' => $chunk,
                ]);

            if (! $response->successful()) {
                return null;
            }

            $data = $response->json();
            if (! is_array($data) || ! isset($data[0]) || ! is_array($data[0])) {
                return null;
            }

            $output = '';
            foreach ($data[0] as $segment) {
                if (is_array($segment) && isset($segment[0]) && is_string($segment[0])) {
                    $output .= $segment[0];
                }
            }

            $output = trim($output);

            return $output !== '' ? $output : null;
        } catch (Throwable) {
            return null;
        }
    }
}
