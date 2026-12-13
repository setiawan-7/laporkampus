<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class GeminiService
{
    public function analyzeReport(
        string $deskripsi,
        array $kategoriTersedia,
        array $prioritasTersedia,
        array $unitTersedia
    ): array {
        $apiKey = config('services.gemini.api_key');

        if (!$apiKey) {
            throw new RuntimeException('Gemini API Key belum dikonfigurasi.');
        }

        $prompt = "
            Kamu adalah AI untuk sistem pelaporan kampus.

            Analisis deskripsi laporan berikut dan tentukan:

            1. Kategori yang paling sesuai.
            Pilih hanya dari: " . implode(', ', $kategoriTersedia) . "

            2. Tingkat prioritas berdasarkan urgensi.
            Pilih hanya dari: " . implode(', ', $prioritasTersedia) . "

            3. Unit tujuan yang paling tepat.
            Pilih hanya dari: " . implode(', ', $unitTersedia) . "

            Deskripsi laporan:
            {$deskripsi}

            Jawab dalam format JSON saja, tanpa penjelasan tambahan:
            {
                \"kategori\": \"nama kategori\",
                \"prioritas\": \"nama prioritas\",
                \"unit_tujuan\": \"nama unit\"
            }
        ";

        $response = Http::withHeaders([
            'x-goog-api-key' => $apiKey,
        ])->timeout(30)->post(
            'https://generativelanguage.googleapis.com/v1beta/models/gemini-3.8-flash:generateContent',
            [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt],
                        ],
                    ],
                ],
                'generationConfig' => [
                    'thinkingConfig' => [
                        'thinkingLevel' => 'LOW',
                    ],
                    'responseMimeType' => 'application/json',
                    'maxOutputTokens' => 256,
                ],
            ]
        );

        if (!$response->successful()) {
            throw new RuntimeException(
                'Permintaan Gemini gagal. Kode HTTP: ' .
                $response->status()
            );
        }

        $hasil = $response->json('candidates.0.content.parts.0.text');

        if (!is_string($hasil)) {
            throw new RuntimeException('Respons AI tidak valid.');
        }

        $hasil = json_decode($hasil, true);

        if (!is_array($hasil)) {
            throw new RuntimeException('Format hasil AI tidak valid.');
        }

        $kategori = $hasil['kategori'] ?? null;
        $prioritas = $hasil['prioritas'] ?? null;
        $unit = $hasil['unit_tujuan'] ?? null;

        if (
            !in_array($kategori, $kategoriTersedia, true) ||
            !in_array($prioritas, $prioritasTersedia, true) ||
            !in_array($unit, $unitTersedia, true)
        ) {
            throw new RuntimeException(
                'Hasil rekomendasi AI tidak sesuai daftar pilihan.'
            );
        }

        return [
            'kategori' => $kategori,
            'prioritas' => $prioritas,
            'unit_tujuan' => $unit,
        ];
    }
}
