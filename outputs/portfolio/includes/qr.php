<?php
declare(strict_types=1);

/**
 * Minimal ISO/IEC 18004 QR Code encoder (byte mode, error correction L, versions 1-10).
 * Returns an inline SVG so the profile QR codes always match the links stored in the database.
 */
function qrMatrix(string $text): array {
    // [ecc codewords per block, data codewords for each block]
    $versions = [
        1 => [7, [19]], 2 => [10, [34]], 3 => [15, [55]], 4 => [20, [80]], 5 => [26, [108]],
        6 => [18, [68, 68]], 7 => [20, [78, 78]], 8 => [24, [97, 97]], 9 => [30, [116, 116]],
        10 => [18, [68, 68, 69, 69]],
    ];
    $alignment = [
        1 => [], 2 => [6, 18], 3 => [6, 22], 4 => [6, 26], 5 => [6, 30], 6 => [6, 34],
        7 => [6, 22, 38], 8 => [6, 24, 42], 9 => [6, 26, 46], 10 => [6, 28, 50],
    ];
    $length = strlen($text);
    $version = 0;
    foreach ($versions as $v => [$ecc, $blocks]) {
        $countBits = $v < 10 ? 8 : 16;
        if (4 + $countBits + 8 * $length <= 8 * array_sum($blocks)) { $version = $v; break; }
    }
    if (!$version) throw new LengthException('The text is too long for the QR code.');
    [$eccLength, $blocks] = $versions[$version];
    $dataLength = array_sum($blocks);
    $n = 17 + 4 * $version;

    // Bit stream: mode, character count, data, terminator and padding.
    $bits = '0100'.str_pad(decbin($length), $version < 10 ? 8 : 16, '0', STR_PAD_LEFT);
    for ($i = 0; $i < $length; $i++) $bits .= str_pad(decbin(ord($text[$i])), 8, '0', STR_PAD_LEFT);
    $bits .= str_repeat('0', min(4, $dataLength * 8 - strlen($bits)));
    $bits .= str_repeat('0', (8 - strlen($bits) % 8) % 8);
    $codewords = array_map('bindec', str_split($bits, 8));
    for ($pad = 0; count($codewords) < $dataLength; $pad++) $codewords[] = $pad % 2 ? 0x11 : 0xEC;

    // Reed-Solomon error correction over GF(256), polynomial 0x11d.
    $exp = []; $log = []; $x = 1;
    for ($i = 0; $i < 255; $i++) {
        $exp[$i] = $x; $log[$x] = $i;
        $x <<= 1;
        if ($x & 256) $x ^= 0x11d;
    }
    for ($i = 255; $i < 512; $i++) $exp[$i] = $exp[$i - 255];
    $mul = fn(int $a, int $b): int => ($a && $b) ? $exp[$log[$a] + $log[$b]] : 0;
    $generator = [1];
    for ($i = 0; $i < $eccLength; $i++) {
        $next = array_fill(0, count($generator) + 1, 0);
        foreach ($generator as $j => $coefficient) {
            $next[$j] ^= $coefficient;
            $next[$j + 1] ^= $mul($coefficient, $exp[$i]);
        }
        $generator = $next;
    }
    $dataBlocks = []; $eccBlocks = []; $offset = 0;
    foreach ($blocks as $size) {
        $block = array_slice($codewords, $offset, $size);
        $offset += $size;
        $remainder = array_fill(0, $eccLength, 0);
        foreach ($block as $byte) {
            $factor = $byte ^ array_shift($remainder);
            $remainder[] = 0;
            for ($j = 0; $j < $eccLength; $j++) $remainder[$j] ^= $mul($generator[$j + 1], $factor);
        }
        $dataBlocks[] = $block;
        $eccBlocks[] = $remainder;
    }
    $final = [];
    for ($i = 0, $longest = max($blocks); $i < $longest; $i++) {
        foreach ($dataBlocks as $block) if (isset($block[$i])) $final[] = $block[$i];
    }
    for ($i = 0; $i < $eccLength; $i++) {
        foreach ($eccBlocks as $block) $final[] = $block[$i];
    }

    // Function patterns. null means that a module still needs data.
    $base = array_fill(0, $n, array_fill(0, $n, null));
    foreach ([[0, 0], [$n - 7, 0], [0, $n - 7]] as [$row, $col]) {
        for ($r = -1; $r <= 7; $r++) {
            for ($c = -1; $c <= 7; $c++) {
                if ($row + $r < 0 || $row + $r >= $n || $col + $c < 0 || $col + $c >= $n) continue;
                $base[$row + $r][$col + $c] = ($r >= 0 && $r <= 6 && ($c === 0 || $c === 6))
                    || ($c >= 0 && $c <= 6 && ($r === 0 || $r === 6))
                    || ($r >= 2 && $r <= 4 && $c >= 2 && $c <= 4);
            }
        }
    }
    foreach ($alignment[$version] as $row) {
        foreach ($alignment[$version] as $col) {
            if ($base[$row][$col] !== null) continue;
            for ($r = -2; $r <= 2; $r++) {
                for ($c = -2; $c <= 2; $c++) {
                    $base[$row + $r][$col + $c] = max(abs($r), abs($c)) === 2 || ($r === 0 && $c === 0);
                }
            }
        }
    }
    for ($i = 8; $i < $n - 8; $i++) {
        if ($base[$i][6] === null) $base[$i][6] = $i % 2 === 0;
        if ($base[6][$i] === null) $base[6][$i] = $i % 2 === 0;
    }
    $bchLength = fn(int $value): int => strlen(decbin($value));
    $bch = function (int $value, int $poly, int $shift) use ($bchLength): int {
        $remainder = $value << $shift;
        while ($bchLength($remainder) >= $bchLength($poly)) {
            $remainder ^= $poly << ($bchLength($remainder) - $bchLength($poly));
        }
        return $remainder;
    };
    $writeFormat = function (array &$m, int $mask) use ($n, $bch): void {
        $data = (1 << 3) | $mask; // error correction level L
        $format = (($data << 10) | $bch($data, 0x537, 10)) ^ 0x5412;
        for ($i = 0; $i < 15; $i++) {
            $bit = (($format >> $i) & 1) === 1;
            $m[$i < 6 ? $i : ($i < 8 ? $i + 1 : $n - 15 + $i)][8] = $bit;
            $m[8][$i < 8 ? $n - $i - 1 : ($i < 9 ? 15 - $i : 14 - $i)] = $bit;
        }
        $m[$n - 8][8] = true;
    };
    $writeFormat($base, 0);
    if ($version >= 7) {
        $info = ($version << 12) | $bch($version, 0x1f25, 12);
        for ($i = 0; $i < 18; $i++) {
            $bit = (($info >> $i) & 1) === 1;
            $base[intdiv($i, 3)][$i % 3 + $n - 11] = $bit;
            $base[$i % 3 + $n - 11][intdiv($i, 3)] = $bit;
        }
    }

    $masks = [
        fn($r, $c) => ($r + $c) % 2 === 0,
        fn($r, $c) => $r % 2 === 0,
        fn($r, $c) => $c % 3 === 0,
        fn($r, $c) => ($r + $c) % 3 === 0,
        fn($r, $c) => (intdiv($r, 2) + intdiv($c, 3)) % 2 === 0,
        fn($r, $c) => ($r * $c) % 2 + ($r * $c) % 3 === 0,
        fn($r, $c) => (($r * $c) % 2 + ($r * $c) % 3) % 2 === 0,
        fn($r, $c) => (($r * $c) % 3 + ($r + $c) % 2) % 2 === 0,
    ];
    $penalty = function (array $m) use ($n): int {
        $score = 0;
        foreach ([false, true] as $columns) {
            for ($a = 0; $a < $n; $a++) {
                $line = [];
                for ($b = 0; $b < $n; $b++) $line[] = $columns ? $m[$b][$a] : $m[$a][$b];
                for ($i = 0; $i < $n;) {
                    $j = $i;
                    while ($j < $n && $line[$j] === $line[$i]) $j++;
                    if ($j - $i >= 5) $score += 3 + $j - $i - 5;
                    $i = $j;
                }
                $text = implode('', array_map(fn($d) => $d ? '1' : '0', $line));
                $score += 40 * (substr_count($text, '10111010000') + substr_count($text, '00001011101'));
            }
        }
        $dark = 0;
        for ($r = 0; $r < $n; $r++) {
            for ($c = 0; $c < $n; $c++) {
                if ($m[$r][$c]) $dark++;
                if ($r < $n - 1 && $c < $n - 1 && $m[$r][$c] === $m[$r][$c + 1]
                    && $m[$r][$c] === $m[$r + 1][$c] && $m[$r][$c] === $m[$r + 1][$c + 1]) $score += 3;
            }
        }
        return $score + 10 * intdiv(abs(20 * $dark - 10 * $n * $n), $n * $n);
    };

    $best = null; $bestScore = PHP_INT_MAX;
    foreach ($masks as $number => $applies) {
        $m = $base;
        $row = $n - 1; $step = -1; $bit = 7; $index = 0;
        for ($col = $n - 1; $col > 0; $col -= 2) {
            if ($col === 6) $col--;
            while (true) {
                for ($c = 0; $c < 2; $c++) {
                    if ($m[$row][$col - $c] !== null) continue;
                    $value = $index < count($final) && (($final[$index] >> $bit) & 1) === 1;
                    if ($applies($row, $col - $c)) $value = !$value;
                    $m[$row][$col - $c] = $value;
                    if (--$bit < 0) { $index++; $bit = 7; }
                }
                $row += $step;
                if ($row < 0 || $row >= $n) { $row -= $step; $step = -$step; break; }
            }
        }
        $writeFormat($m, $number);
        $score = $penalty($m);
        if ($score < $bestScore) { $bestScore = $score; $best = $m; }
    }
    return $best;
}

function qrSvg(string $text, string $label = ''): string {
    $m = qrMatrix($text);
    $n = count($m);
    $size = $n + 8; // four-module quiet zone
    $path = '';
    for ($r = 0; $r < $n; $r++) {
        for ($c = 0; $c < $n;) {
            if (!$m[$r][$c]) { $c++; continue; }
            $start = $c;
            while ($c < $n && $m[$r][$c]) $c++;
            $path .= 'M'.($start + 4).' '.($r + 4).'h'.($c - $start).'v1h-'.($c - $start).'z';
        }
    }
    return '<svg class="qr-svg" viewBox="0 0 '.$size.' '.$size.'" shape-rendering="crispEdges" role="img" aria-label="'
        .htmlspecialchars($label, ENT_QUOTES, 'UTF-8').'" data-qr="'.htmlspecialchars($text, ENT_QUOTES, 'UTF-8').'">'
        .'<rect width="'.$size.'" height="'.$size.'" rx="2.5" fill="#f7f2e9"/>'
        .'<path fill="#090e16" d="'.$path.'"/></svg>';
}
