<?php

namespace App\Services;

use App\Models\TableRestaurant;
use InvalidArgumentException;

class QrCodeService
{
    public function urlPourTable(TableRestaurant $table): string
    {
        return route('client.menu.table', ['jeton' => $table->jeton_qr]);
    }

    public function svgPourTable(TableRestaurant $table, int $size = 240): string
    {
        return $this->genererSvg($this->urlPourTable($table), $size);
    }

    public function genererSvg(string $contenu, int $size = 240): string
    {
        $matrix = $this->construireMatriceByteMode($contenu);
        $count = count($matrix);
        $quietZone = 4;
        $totalModules = $count + ($quietZone * 2);
        $viewBoxSize = $totalModules * 10;

        $rects = [];
        for ($r = 0; $r < $count; $r++) {
            for ($c = 0; $c < $count; $c++) {
                if ($matrix[$r][$c] === 1) {
                    $x = ($c + $quietZone) * 10;
                    $y = ($r + $quietZone) * 10;
                    $rects[] = sprintf('<rect x="%d" y="%d" width="10" height="10"/>', $x, $y);
                }
            }
        }

        $body = implode('', $rects);

        return sprintf(
            '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 %1$d %1$d" width="%2$d" height="%2$d" shape-rendering="crispEdges" role="img" aria-label="QR Code">'
            . '<rect width="100%%" height="100%%" fill="#ffffff"/>'
            . '<g fill="#141210">%3$s</g>'
            . '</svg>',
            $viewBoxSize,
            $size,
            $body
        );
    }

    /**
     * Matrice QR Version 1 à 6 en mode Byte (ECC niveau L).
     * Couvre les URLs de table jusqu'à ~114 caractères.
     */
    private function construireMatriceByteMode(string $data): array
    {
        $bytes = array_values(unpack('C*', $data));
        $len = count($bytes);

        // Capacités data codewords (ECC L) pour versions 1..6
        $capacities = [
            1 => 19,
            2 => 34,
            3 => 55,
            4 => 80,
            5 => 108,
            6 => 136,
        ];

        $version = null;
        foreach ($capacities as $v => $cap) {
            // 4 bits mode + 8 bits length (versions 1..9) + 8*len bits
            $neededBytes = (int) ceil((4 + 8 + ($len * 8)) / 8);
            if ($neededBytes <= $cap) {
                $version = $v;
                break;
            }
        }

        if ($version === null) {
            throw new InvalidArgumentException('URL du QR code trop longue pour les versions 1 à 6.');
        }

        $size = 17 + (4 * $version);
        $matrix = array_fill(0, $size, array_fill(0, $size, null));
        $reserved = array_fill(0, $size, array_fill(0, $size, false));

        $this->placerFinderPatterns($matrix, $reserved, $size);
        $this->placerTimingPatterns($matrix, $reserved, $size);
        $this->placerDarkModule($matrix, $reserved, $version);
        if ($version >= 2) {
            $this->placerAlignmentPatterns($matrix, $reserved, $version);
        }
        $this->reserverFormatInfo($reserved, $size);

        $dataCodewords = $this->encoderDataCodewords($bytes, $capacities[$version]);
        $eccCodewords = $this->calculerEccCodewords($dataCodewords, $version);
        $allCodewords = array_merge($dataCodewords, $eccCodewords);

        $bits = [];
        foreach ($allCodewords as $cw) {
            for ($b = 7; $b >= 0; $b--) {
                $bits[] = ($cw >> $b) & 1;
            }
        }

        $this->placerBitsData($matrix, $reserved, $bits, $size);
        $this->appliquerMasque0($matrix, $reserved, $size);
        $this->placerFormatInfo($matrix, $size);

        return $matrix;
    }

    private function placerFinderPatterns(array &$matrix, array &$reserved, int $size): void
    {
        $origins = [
            [0, 0],
            [0, $size - 7],
            [$size - 7, 0],
        ];

        foreach ($origins as [$top, $left]) {
            for ($r = -1; $r <= 7; $r++) {
                for ($c = -1; $c <= 7; $c++) {
                    $rr = $top + $r;
                    $cc = $left + $c;
                    if ($rr < 0 || $rr >= $size || $cc < 0 || $cc >= $size) {
                        continue;
                    }
                    $inBox = ($r >= 0 && $r <= 6 && $c >= 0 && $c <= 6);
                    $isBorder = ($r === 0 || $r === 6 || $c === 0 || $c === 6);
                    $isCenter = ($r >= 2 && $r <= 4 && $c >= 2 && $c <= 4);

                    $matrix[$rr][$cc] = ($inBox && ($isBorder || $isCenter)) ? 1 : 0;
                    $reserved[$rr][$cc] = true;
                }
            }
        }
    }

    private function placerTimingPatterns(array &$matrix, array &$reserved, int $size): void
    {
        for ($i = 8; $i < $size - 8; $i++) {
            $val = ($i % 2 === 0) ? 1 : 0;
            if (!$reserved[6][$i]) {
                $matrix[6][$i] = $val;
                $reserved[6][$i] = true;
            }
            if (!$reserved[$i][6]) {
                $matrix[$i][6] = $val;
                $reserved[$i][6] = true;
            }
        }
    }

    private function placerDarkModule(array &$matrix, array &$reserved, int $version): void
    {
        $r = (4 * $version) + 9;
        $c = 8;
        $matrix[$r][$c] = 1;
        $reserved[$r][$c] = true;
    }

    private function placerAlignmentPatterns(array &$matrix, array &$reserved, int $version): void
    {
        $centers = match ($version) {
            2 => [6, 18],
            3 => [6, 22],
            4 => [6, 26],
            5 => [6, 30],
            6 => [6, 34],
            default => [],
        };

        foreach ($centers as $rCenter) {
            foreach ($centers as $cCenter) {
                if ($reserved[$rCenter][$cCenter]) {
                    continue;
                }
                for ($r = -2; $r <= 2; $r++) {
                    for ($c = -2; $c <= 2; $c++) {
                        $rr = $rCenter + $r;
                        $cc = $cCenter + $c;
                        $isEdge = abs($r) === 2 || abs($c) === 2;
                        $isCenter = ($r === 0 && $c === 0);
                        $matrix[$rr][$cc] = ($isEdge || $isCenter) ? 1 : 0;
                        $reserved[$rr][$cc] = true;
                    }
                }
            }
        }
    }

    private function reserverFormatInfo(array &$reserved, int $size): void
    {
        for ($i = 0; $i < 9; $i++) {
            if ($i < $size) {
                $reserved[8][$i] = true;
                $reserved[$i][8] = true;
            }
        }
        for ($i = 0; $i < 8; $i++) {
            $reserved[8][$size - 1 - $i] = true;
            $reserved[$size - 1 - $i][8] = true;
        }
    }

    private function encoderDataCodewords(array $bytes, int $totalDataCodewords): array
    {
        $bits = [];
        // Mode Byte = 0100
        foreach ([0, 1, 0, 0] as $bit) {
            $bits[] = $bit;
        }

        // Character count (8 bits)
        $count = count($bytes);
        for ($b = 7; $b >= 0; $b--) {
            $bits[] = ($count >> $b) & 1;
        }

        // Données en bits
        foreach ($bytes as $byte) {
            for ($b = 7; $b >= 0; $b--) {
                $bits[] = ($byte >> $b) & 1;
            }
        }

        // Terminator (jusqu'à 4 bits à 0)
        $maxBits = $totalDataCodewords * 8;
        for ($i = 0; $i < 4 && count($bits) < $maxBits; $i++) {
            $bits[] = 0;
        }

        while (count($bits) % 8 !== 0) {
            $bits[] = 0;
        }

        $codewords = [];
        for ($i = 0; $i < count($bits); $i += 8) {
            $val = 0;
            for ($j = 0; $j < 8; $j++) {
                $val = ($val << 1) | $bits[$i + $j];
            }
            $codewords[] = $val;
        }

        $padBytes = [0xEC, 0x11];
        $pIndex = 0;
        while (count($codewords) < $totalDataCodewords) {
            $codewords[] = $padBytes[$pIndex % 2];
            $pIndex++;
        }

        return $codewords;
    }

    private function calculerEccCodewords(array $dataCodewords, int $version): array
    {
        $eccCount = match ($version) {
            1 => 7,
            2 => 10,
            3 => 15,
            4 => 20,
            5 => 26,
            6 => 18,
            default => 10,
        };

        $gfExp = array_fill(0, 512, 0);
        $gfLog = array_fill(0, 256, 0);
        $x = 1;
        for ($i = 0; $i < 255; $i++) {
            $gfExp[$i] = $x;
            $gfLog[$x] = $i;
            $x <<= 1;
            if ($x & 0x100) {
                $x ^= 0x11D;
            }
        }
        for ($i = 255; $i < 512; $i++) {
            $gfExp[$i] = $gfExp[$i - 255];
        }

        $poly = [1];
        for ($i = 0; $i < $eccCount; $i++) {
            $factor = [1, $gfExp[$i]];
            $next = array_fill(0, count($poly) + count($factor) - 1, 0);
            foreach ($poly as $aIdx => $aVal) {
                foreach ($factor as $bIdx => $bVal) {
                    if ($aVal !== 0 && $bVal !== 0) {
                        $next[$aIdx + $bIdx] ^= $gfExp[($gfLog[$aVal] + $gfLog[$bVal]) % 255];
                    }
                }
            }
            $poly = $next;
        }

        $msg = array_merge($dataCodewords, array_fill(0, $eccCount, 0));
        for ($i = 0; $i < count($dataCodewords); $i++) {
            $coef = $msg[$i];
            if ($coef !== 0) {
                for ($j = 1; $j < count($poly); $j++) {
                    if ($poly[$j] !== 0) {
                        $msg[$i + $j] ^= $gfExp[($gfLog[$coef] + $gfLog[$poly[$j]]) % 255];
                    }
                }
            }
        }

        return array_slice($msg, count($dataCodewords));
    }

    private function placerBitsData(array &$matrix, array $reserved, array $bits, int $size): void
    {
        $bitIdx = 0;
        $totalBits = count($bits);
        $dirUp = true;

        for ($col = $size - 1; $col >= 1; $col -= 2) {
            if ($col === 6) {
                $col = 5;
            }

            $rows = $dirUp ? range($size - 1, 0) : range(0, $size - 1);
            foreach ($rows as $row) {
                foreach ([$col, $col - 1] as $c) {
                    if ($c < 0 || $reserved[$row][$c]) {
                        continue;
                    }
                    $matrix[$row][$c] = ($bitIdx < $totalBits) ? $bits[$bitIdx] : 0;
                    $bitIdx++;
                }
            }
            $dirUp = !$dirUp;
        }
    }

    private function appliquerMasque0(array &$matrix, array $reserved, int $size): void
    {
        for ($r = 0; $r < $size; $r++) {
            for ($c = 0; $c < $size; $c++) {
                if (!$reserved[$r][$c] && (($r + $c) % 2 === 0)) {
                    $matrix[$r][$c] ^= 1;
                }
            }
        }
    }

    private function placerFormatInfo(array &$matrix, int $size): void
    {
        // ECC L (01) + Mask 0 (000) => 01000 => BCH bits = 010001011110110
        $formatBits = [0, 1, 0, 0, 0, 1, 0, 1, 1, 1, 1, 0, 1, 1, 0];

        $coordsA = [
            [8, 0], [8, 1], [8, 2], [8, 3], [8, 4], [8, 5], [8, 7], [8, 8],
            [7, 8], [5, 8], [4, 8], [3, 8], [2, 8], [1, 8], [0, 8],
        ];
        foreach ($coordsA as $idx => [$r, $c]) {
            $matrix[$r][$c] = $formatBits[$idx];
        }

        $coordsB = [
            [$size - 1, 8], [$size - 2, 8], [$size - 3, 8], [$size - 4, 8],
            [$size - 5, 8], [$size - 6, 8], [$size - 7, 8],
            [8, $size - 8], [8, $size - 7], [8, $size - 6], [8, $size - 5],
            [8, $size - 4], [8, $size - 3], [8, $size - 2], [8, $size - 1],
        ];
        foreach ($coordsB as $idx => [$r, $c]) {
            $matrix[$r][$c] = $formatBits[$idx];
        }
    }
}