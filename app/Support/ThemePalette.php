<?php

namespace App\Support;

class ThemePalette
{
    public static function for(?string $theme, array $custom = []): array
    {
        $theme = in_array($theme, ['light', 'dark', 'blue', 'custom'], true) ? $theme : 'light';

        $palettes = [
            'light' => [
                'name' => 'light',
                'bg' => '#eef5f3',
                'surface' => '#ffffff',
                'surface2' => '#f7faf9',
                'ink' => '#101828',
                'muted' => '#667085',
                'line' => '#d0d5dd',
                'brand' => '#0f766e',
                'brand2' => '#2563eb',
                'brandSoft' => '#ecfdf3',
                'brandSoftText' => '#0f766e',
                'tableHead' => '#2563eb',
                'tableHeadBorder' => '#1d4ed8',
                'rowEven' => '#f8fafc',
                'excelTitle' => '#0f766e',
                'excelSubtitle' => '#ecfdf3',
            ],
            'dark' => [
                'name' => 'dark',
                'bg' => '#0b1220',
                'surface' => '#111827',
                'surface2' => '#1f2937',
                'ink' => '#f8fafc',
                'muted' => '#cbd5e1',
                'line' => '#334155',
                'brand' => '#14b8a6',
                'brand2' => '#60a5fa',
                'brandSoft' => '#0f2f33',
                'brandSoftText' => '#5eead4',
                'tableHead' => '#0f766e',
                'tableHeadBorder' => '#14b8a6',
                'rowEven' => '#172033',
                'excelTitle' => '#111827',
                'excelSubtitle' => '#1f2937',
            ],
            'blue' => [
                'name' => 'blue',
                'bg' => '#071a33',
                'surface' => '#0f2f57',
                'surface2' => '#123b6d',
                'ink' => '#eff6ff',
                'muted' => '#b9d7ff',
                'line' => '#1d5f9f',
                'brand' => '#38bdf8',
                'brand2' => '#2563eb',
                'brandSoft' => '#123b6d',
                'brandSoftText' => '#bae6fd',
                'tableHead' => '#2563eb',
                'tableHeadBorder' => '#38bdf8',
                'rowEven' => '#123b6d',
                'excelTitle' => '#0f2f57',
                'excelSubtitle' => '#123b6d',
            ],
        ];

        if ($theme === 'custom') {
            $base = $palettes['dark'];

            foreach (['bg', 'surface', 'surface2', 'ink', 'muted', 'line', 'brand', 'brand2'] as $key) {
                $value = $custom[$key] ?? $custom["theme_{$key}"] ?? null;
                if (is_string($value) && preg_match('/^#[0-9a-fA-F]{6}$/', $value)) {
                    $base[$key] = strtolower($value);
                }
            }

            $base['name'] = 'custom';
            $base['brandSoft'] = $base['surface2'];
            $base['brandSoftText'] = $base['brand'];
            $base['tableHead'] = $base['brand2'];
            $base['tableHeadBorder'] = $base['brand'];
            $base['rowEven'] = $base['surface2'];
            $base['excelTitle'] = $base['surface'];
            $base['excelSubtitle'] = $base['surface2'];

            return $base;
        }

        return $palettes[$theme];
    }

    public static function excelColor(array $palette, string $key): string
    {
        return ltrim($palette[$key] ?? '#ffffff', '#');
    }
}
