<?php

namespace Database\Seeders;

use App\Models\Gerecht;
use App\Models\GerechtSoort;
use Illuminate\Database\Seeder;
use RuntimeException;

class GerechtenSeeder extends Seeder
{
    public function run(): void
    {
        $sql = file_get_contents(database_path('seeders/data/gouden_draak_menu.sql'));

        if (! preg_match('/INSERT INTO `menu` VALUES (.*);/s', $sql, $matches)) {
            throw new RuntimeException('Menu insert statement not found.');
        }

        Gerecht::query()->delete();
        GerechtSoort::query()->delete();

        $categories = [];

        foreach ($this->parseRows($matches[1]) as $row) {
            $columns = $this->parseColumns($row);

            $id = (int) $columns[0];
            $menuNumber = $columns[1];
            $menuSuffix = $this->cleanText($columns[2]);
            $name = $this->cleanText($columns[3]);
            $price = (float) $columns[4];
            $categoryName = $this->cleanText($columns[5]) ?? 'OVERIG';
            $description = $this->cleanText($columns[6]);

            if (! isset($categories[$categoryName])) {
                $categories[$categoryName] = GerechtSoort::create([
                    'naam' => $categoryName,
                    'aangemaakt_op' => now(),
                    'gewijzigd_op' => now(),
                ]);
            }

            Gerecht::create([
                'nummer' => $this->dishNumber($id, $menuNumber, $menuSuffix),
                'soort' => $categories[$categoryName]->id,
                'aanbieding' => null,
                'naam' => $name,
                'prijs' => $price,
                'beschrijving' => $description,
                'aangemaakt_op' => now(),
                'gewijzigd_op' => now(),
            ]);
        }
    }

    private function parseRows(string $values): array
    {
        $rows = [];
        $current = '';
        $depth = 0;
        $inString = false;
        $escaped = false;

        foreach (str_split($values) as $char) {
            if ($inString) {
                if ($escaped) {
                    $current .= $char;
                    $escaped = false;
                    continue;
                }

                if ($char === '\\') {
                    $current .= $char;
                    $escaped = true;
                    continue;
                }

                if ($char === "'") {
                    $inString = false;
                }

                $current .= $char;
                continue;
            }

            if ($char === "'") {
                $inString = true;
                $current .= $char;
                continue;
            }

            if ($char === '(') {
                if ($depth === 0) {
                    $current = '';
                } else {
                    $current .= $char;
                }

                $depth++;
                continue;
            }

            if ($char === ')') {
                $depth--;

                if ($depth === 0) {
                    $rows[] = $current;
                    $current = '';
                    continue;
                }
            }

            if ($depth > 0) {
                $current .= $char;
            }
        }

        return $rows;
    }

    private function parseColumns(string $row): array
    {
        return array_map(function ($value) {
            $value = trim($value);

            if (strtoupper($value) === 'NULL') {
                return null;
            }

            return $value;
        }, str_getcsv($row, ',', "'", '\\'));
    }

    private function cleanText(?string $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        $value = html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $value = str_ireplace(['<br>', '<br/>', '<br />'], ' - ', $value);
        $value = strip_tags($value);
        $value = preg_replace('/\s+/', ' ', $value);

        return trim($value);
    }

    private function dishNumber(int $id, mixed $menuNumber, ?string $menuSuffix): string
    {
        if ($menuNumber !== null) {
            return (string) $menuNumber . ($menuSuffix ?? '');
        }

        return $menuSuffix ?: (string) $id;
    }
}
