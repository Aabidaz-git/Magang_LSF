<?php

namespace App\Services;

/**
 * Pure-PHP ISO/IEC 18004 QR Code SVG generator (Byte mode, ECC Level M, Versions 1..8)
 * untuk menghasilkan QR Code verifikasi e-STLS tanpa dependensi eksternal tambahan.
 */
class QrCodeService
{
    /**
     * @var array<int, array{dataBytes: int, ecBytes: int, alignment: list<int>}>
     */
    private const VERSIONS = [
        1 => ['dataBytes' => 16, 'ecBytes' => 10, 'alignment' => []],
        2 => ['dataBytes' => 28, 'ecBytes' => 16, 'alignment' => [6, 18]],
        3 => ['dataBytes' => 44, 'ecBytes' => 26, 'alignment' => [6, 22]],
        4 => ['dataBytes' => 64, 'ecBytes' => 18, 'alignment' => [6, 26]],
        5 => ['dataBytes' => 86, 'ecBytes' => 24, 'alignment' => [6, 30]],
        6 => ['dataBytes' => 108, 'ecBytes' => 16, 'alignment' => [6, 34]],
        7 => ['dataBytes' => 124, 'ecBytes' => 18, 'alignment' => [6, 22, 38]],
        8 => ['dataBytes' => 154, 'ecBytes' => 22, 'alignment' => [6, 24, 42]],
    ];

    /**
     * Block structure per version for ECC Level M: [group1Blocks, group1Data, group2Blocks, group2Data].
     *
     * @var array<int, array{0: int, 1: int, 2: int, 3: int, 4: int}>
     */
    private const BLOCKS_M = [
        1 => [1, 16, 0, 0, 10],
        2 => [1, 28, 0, 0, 16],
        3 => [1, 44, 0, 0, 26],
        4 => [2, 32, 0, 0, 18],
        5 => [2, 43, 0, 0, 24],
        6 => [4, 27, 0, 0, 16],
        7 => [4, 31, 0, 0, 18],
        8 => [2, 38, 2, 39, 22],
    ];

    public function renderSvg(string $payload, int $size = 120): string
    {
        $matrix = $this->encodeMatrix($payload);
        $dim = count($matrix);
        $quiet = 2;
        $total = $dim + ($quiet * 2);

        $paths = [];
        for ($y = 0; $y < $dim; $y++) {
            for ($x = 0; $x < $dim; $x++) {
                if ($matrix[$y][$x] === 1) {
                    $px = $x + $quiet;
                    $py = $y + $quiet;
                    $paths[] = "M{$px},{$py}h1v1h-1z";
                }
            }
        }

        $d = implode('', $paths);

        return sprintf(
            '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 %d %d" width="%d" height="%d" shape-rendering="crispEdges" role="img" aria-label="QR Verifikasi e-STLS"><rect width="%d" height="%d" fill="#ffffff"/><path d="%s" fill="#0f172a"/></svg>',
            $total,
            $total,
            $size,
            $size,
            $total,
            $total,
            $d
        );
    }

    /**
     * @return list<list<int>>
     */
    private function encodeMatrix(string $payload): array
    {
        $bytes = array_values(unpack('C*', $payload) ?: []);
        $len = count($bytes);

        $version = 1;
        foreach (self::VERSIONS as $v => $spec) {
            if ($len + 2 <= $spec['dataBytes']) {
                $version = $v;
                break;
            }
            $version = $v;
        }

        $spec = self::VERSIONS[$version];
        if ($len + 2 > $spec['dataBytes']) {
            $bytes = array_slice($bytes, 0, $spec['dataBytes'] - 2);
            $len = count($bytes);
        }

        // Bitstream: Mode 0100 (Byte), 8-bit char count (versions 1-9), payload bytes
        $bits = '0100' . str_pad(decbin($len), 8, '0', STR_PAD_LEFT);
        foreach ($bytes as $b) {
            $bits .= str_pad(decbin($b), 8, '0', STR_PAD_LEFT);
        }

        $capacityBits = $spec['dataBytes'] * 8;
        $bits .= str_repeat('0', min(4, $capacityBits - strlen($bits)));
        while (strlen($bits) % 8 !== 0) {
            $bits .= '0';
        }

        $padBytes = ['11101100', '00010001'];
        $padIdx = 0;
        while (strlen($bits) < $capacityBits) {
            $bits .= $padBytes[$padIdx % 2];
            $padIdx++;
        }

        $dataCodewords = [];
        for ($i = 0; $i < strlen($bits); $i += 8) {
            $dataCodewords[] = bindec(substr($bits, $i, 8));
        }

        [$g1Count, $g1Size, $g2Count, $g2Size, $ecCount] = self::BLOCKS_M[$version];
        $blocks = [];
        $ecBlocks = [];
        $offset = 0;

        for ($b = 0; $b < $g1Count; $b++) {
            $slice = array_slice($dataCodewords, $offset, $g1Size);
            $offset += $g1Size;
            $blocks[] = $slice;
            $ecBlocks[] = $this->rsCompute($slice, $ecCount);
        }
        for ($b = 0; $b < $g2Count; $b++) {
            $slice = array_slice($dataCodewords, $offset, $g2Size);
            $offset += $g2Size;
            $blocks[] = $slice;
            $ecBlocks[] = $this->rsCompute($slice, $ecCount);
        }

        // Interleave data & ECC codewords
        $finalBytes = [];
        $maxDataLen = max($g1Size, $g2Size);
        for ($i = 0; $i < $maxDataLen; $i++) {
            foreach ($blocks as $block) {
                if (isset($block[$i])) {
                    $finalBytes[] = $block[$i];
                }
            }
        }
        for ($i = 0; $i < $ecCount; $i++) {
            foreach ($ecBlocks as $ecBlock) {
                if (isset($ecBlock[$i])) {
                    $finalBytes[] = $ecBlock[$i];
                }
            }
        }

        $finalBits = '';
        foreach ($finalBytes as $byte) {
            $finalBits .= str_pad(decbin($byte), 8, '0', STR_PAD_LEFT);
        }
        $finalBits .= str_repeat('0', 7);

        $dim = ($version * 4) + 17;
        $matrix = array_fill(0, $dim, array_fill(0, $dim, -1));
        $reserved = array_fill(0, $dim, array_fill(0, $dim, false));

        $this->placeFinder($matrix, $reserved, 0, 0);
        $this->placeFinder($matrix, $reserved, $dim - 7, 0);
        $this->placeFinder($matrix, $reserved, 0, $dim - 7);
        $this->placeTiming($matrix, $reserved, $dim);
        $this->placeAlignments($matrix, $reserved, $spec['alignment']);
        $this->reserveFormatArea($matrix, $reserved, $dim, $version);

        // Place data bits (zigzag up/down)
        $bitIdx = 0;
        $bitLen = strlen($finalBits);
        $up = true;
        for ($col = $dim - 1; $col > 0; $col -= 2) {
            if ($col === 6) {
                $col--;
            }
            for ($step = 0; $step < $dim; $step++) {
                $row = $up ? ($dim - 1 - $step) : $step;
                for ($c = 0; $c < 2; $c++) {
                    $x = $col - $c;
                    if (! $reserved[$row][$x]) {
                        $val = ($bitIdx < $bitLen && $finalBits[$bitIdx] === '1') ? 1 : 0;
                        $matrix[$row][$x] = $val;
                        $bitIdx++;
                    }
                }
            }
            $up = ! $up;
        }

        // Mask 0 ((row + col) % 2 == 0) with valid format string for ECC M + Mask 0 (101010000010010)
        $bestMask = 0;
        $bestPenalty = PHP_INT_MAX;
        $bestMatrix = $matrix;

        for ($mask = 0; $mask < 8; $mask++) {
            $candidate = $matrix;
            for ($r = 0; $r < $dim; $r++) {
                for ($c = 0; $c < $dim; $c++) {
                    if (! $reserved[$r][$c] && $this->maskCondition($mask, $r, $c)) {
                        $candidate[$r][$c] ^= 1;
                    }
                }
            }
            $this->writeFormatBits($candidate, $dim, $mask);
            if ($version >= 7) {
                $this->writeVersionBits($candidate, $dim, $version);
            }
            $penalty = $this->evaluatePenalty($candidate, $dim);
            if ($penalty < $bestPenalty) {
                $bestPenalty = $penalty;
                $bestMask = $mask;
                $bestMatrix = $candidate;
            }
        }

        unset($bestMask);

        return $bestMatrix;
    }

    /**
     * @param  list<list<int>>  $matrix
     * @param  list<list<bool>>  $reserved
     */
    private function placeFinder(array &$matrix, array &$reserved, int $startX, int $startY): void
    {
        $dim = count($matrix);
        for ($y = -1; $y <= 7; $y++) {
            for ($x = -1; $x <= 7; $x++) {
                $px = $startX + $x;
                $py = $startY + $y;
                if ($px < 0 || $py < 0 || $px >= $dim || $py >= $dim) {
                    continue;
                }
                if ($x === -1 || $x === 7 || $y === -1 || $y === 7) {
                    $matrix[$py][$px] = 0;
                } elseif ($x === 0 || $x === 6 || $y === 0 || $y === 6 || ($x >= 2 && $x <= 4 && $y >= 2 && $y <= 4)) {
                    $matrix[$py][$px] = 1;
                } else {
                    $matrix[$py][$px] = 0;
                }
                $reserved[$py][$px] = true;
            }
        }
    }

    /**
     * @param  list<list<int>>  $matrix
     * @param  list<list<bool>>  $reserved
     */
    private function placeTiming(array &$matrix, array &$reserved, int $dim): void
    {
        for ($i = 8; $i < $dim - 8; $i++) {
            $bit = ($i % 2 === 0) ? 1 : 0;
            if (! $reserved[6][$i]) {
                $matrix[6][$i] = $bit;
                $reserved[6][$i] = true;
            }
            if (! $reserved[$i][6]) {
                $matrix[$i][6] = $bit;
                $reserved[$i][6] = true;
            }
        }
    }

    /**
     * @param  list<list<int>>  $matrix
     * @param  list<list<bool>>  $reserved
     * @param  list<int>  $positions
     */
    private function placeAlignments(array &$matrix, array &$reserved, array $positions): void
    {
        if (empty($positions)) {
            return;
        }

        foreach ($positions as $cy) {
            foreach ($positions as $cx) {
                if ($reserved[$cy][$cx]) {
                    continue;
                }
                for ($dy = -2; $dy <= 2; $dy++) {
                    for ($dx = -2; $dx <= 2; $dx++) {
                        $val = (abs($dx) === 2 || abs($dy) === 2 || ($dx === 0 && $dy === 0)) ? 1 : 0;
                        $matrix[$cy + $dy][$cx + $dx] = $val;
                        $reserved[$cy + $dy][$cx + $dx] = true;
                    }
                }
            }
        }
    }

    /**
     * @param  list<list<int>>  $matrix
     * @param  list<list<bool>>  $reserved
     */
    private function reserveFormatArea(array &$matrix, array &$reserved, int $dim, int $version): void
    {
        for ($i = 0; $i < 9; $i++) {
            if ($i !== 6) {
                $reserved[8][$i] = true;
                $reserved[$i][8] = true;
            }
        }
        for ($i = 0; $i < 8; $i++) {
            $reserved[8][$dim - 1 - $i] = true;
            $reserved[$dim - 1 - $i][8] = true;
        }
        $matrix[$dim - 8][8] = 1;
        $reserved[$dim - 8][8] = true;

        if ($version >= 7) {
            for ($i = 0; $i < 6; $i++) {
                for ($j = 0; $j < 3; $j++) {
                    $reserved[$i][$dim - 11 + $j] = true;
                    $reserved[$dim - 11 + $j][$i] = true;
                }
            }
        }
    }

    private function maskCondition(int $mask, int $r, int $c): bool
    {
        return match ($mask) {
            0 => ($r + $c) % 2 === 0,
            1 => $r % 2 === 0,
            2 => $c % 3 === 0,
            3 => ($r + $c) % 3 === 0,
            4 => (intdiv($r, 2) + intdiv($c, 3)) % 2 === 0,
            5 => (($r * $c) % 2) + (($r * $c) % 3) === 0,
            6 => ((($r * $c) % 2) + (($r * $c) % 3)) % 2 === 0,
            7 => ((($r + $c) % 2) + (($r * $c) % 3)) % 2 === 0,
            default => false,
        };
    }

    /**
     * @param  list<list<int>>  $matrix
     */
    private function writeFormatBits(array &$matrix, int $dim, int $mask): void
    {
        // ECC Level M = 00
        $data = ($mask & 0x7); // 00_MMM
        $rem = $data << 10;
        $gen = 0x537;
        for ($i = 14; $i >= 10; $i--) {
            if (($rem >> $i) & 1) {
                $rem ^= ($gen << ($i - 10));
            }
        }
        $format = (($data << 10) | $rem) ^ 0x5412;

        $bits = [];
        for ($i = 14; $i >= 0; $i--) {
            $bits[] = ($format >> $i) & 1;
        }

        $coords1 = [
            [8, 0], [8, 1], [8, 2], [8, 3], [8, 4], [8, 5], [8, 7], [8, 8],
            [7, 8], [5, 8], [4, 8], [3, 8], [2, 8], [1, 8], [0, 8],
        ];
        for ($i = 0; $i < 15; $i++) {
            [$r, $c] = $coords1[$i];
            $matrix[$r][$c] = $bits[$i];
        }

        for ($i = 0; $i < 7; $i++) {
            $matrix[$dim - 1 - $i][8] = $bits[$i];
        }
        for ($i = 7; $i < 15; $i++) {
            $matrix[8][$dim - 15 + $i] = $bits[$i];
        }
    }

    /**
     * @param  list<list<int>>  $matrix
     */
    private function writeVersionBits(array &$matrix, int $dim, int $version): void
    {
        $rem = $version << 12;
        $gen = 0x1F25;
        for ($i = 17; $i >= 12; $i--) {
            if (($rem >> $i) & 1) {
                $rem ^= ($gen << ($i - 12));
            }
        }
        $bits = ($version << 12) | $rem;
        for ($i = 0; $i < 18; $i++) {
            $bit = ($bits >> $i) & 1;
            $r = intdiv($i, 3);
            $c = $dim - 11 + ($i % 3);
            $matrix[$r][$c] = $bit;
            $matrix[$c][$r] = $bit;
        }
    }

    /**
     * @param  list<list<int>>  $matrix
     */
    private function evaluatePenalty(array $matrix, int $dim): int
    {
        $penalty = 0;
        for ($r = 0; $r < $dim; $r++) {
            $run = 1;
            for ($c = 1; $c < $dim; $c++) {
                if ($matrix[$r][$c] === $matrix[$r][$c - 1]) {
                    $run++;
                    if ($run === 5) {
                        $penalty += 3;
                    } elseif ($run > 5) {
                        $penalty++;
                    }
                } else {
                    $run = 1;
                }
            }
        }
        for ($c = 0; $c < $dim; $c++) {
            $run = 1;
            for ($r = 1; $r < $dim; $r++) {
                if ($matrix[$r][$c] === $matrix[$r - 1][$c]) {
                    $run++;
                    if ($run === 5) {
                        $penalty += 3;
                    } elseif ($run > 5) {
                        $penalty++;
                    }
                } else {
                    $run = 1;
                }
            }
        }

        return $penalty;
    }

    /**
     * @param  list<int>  $data
     * @return list<int>
     */
    private function rsCompute(array $data, int $ecCount): array
    {
        $exp = array_fill(0, 512, 0);
        $log = array_fill(0, 256, 0);
        $x = 1;
        for ($i = 0; $i < 255; $i++) {
            $exp[$i] = $x;
            $log[$x] = $i;
            $x <<= 1;
            if ($x & 0x100) {
                $x ^= 0x11D;
            }
        }
        for ($i = 255; $i < 512; $i++) {
            $exp[$i] = $exp[$i - 255];
        }

        $gen = [1];
        for ($i = 0; $i < $ecCount; $i++) {
            $next = array_fill(0, count($gen) + 1, 0);
            foreach ($gen as $j => $coef) {
                $next[$j] ^= $coef;
                $next[$j + 1] ^= $coef === 0 ? 0 : $exp[$log[$coef] + $i];
            }
            $gen = $next;
        }

        $rem = array_merge($data, array_fill(0, $ecCount, 0));
        $dataLen = count($data);
        for ($i = 0; $i < $dataLen; $i++) {
            $coef = $rem[$i];
            if ($coef !== 0) {
                for ($j = 1; $j < count($gen); $j++) {
                    if ($gen[$j] !== 0) {
                        $rem[$i + $j] ^= $exp[$log[$gen[$j]] + $log[$coef]];
                    }
                }
            }
        }

        return array_slice($rem, $dataLen);
    }
}
