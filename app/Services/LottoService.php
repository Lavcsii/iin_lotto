<?php

namespace App\Services;

class LottoService
{
    public function draw(int $count = 5, int $max = 90): array
    {
        $numbers = [];

        while (count($numbers) < $count) {
            $n = random_int(1, $max);
            if (!in_array($n, $numbers, true)) {
                $numbers[] = $n;
            }
        }

        sort($numbers);
        return $numbers;
    }

    public function simulate(int $runs = 1000000, int $count = 5, int $max = 90): array
    {
        // előfordulások számlálása 1..90
        $freq = array_fill(1, $max, 0);

        for ($i = 0; $i < $runs; $i++) {
            $draw = $this->draw($count, $max);
            foreach ($draw as $n) {
                $freq[$n]++;
            }
        }

        arsort($freq); // csökkenő sorrend (leggyakoribb elöl)

        $mostCommon = array_slice(array_keys($freq), 0, 5);
        $leastCommon = array_slice(array_keys($freq), -5);

        sort($leastCommon);

        return [
            'runs' => $runs,
            'most_common_5' => $mostCommon,
            'least_common_5' => $leastCommon,
            'top10' => array_slice($freq, 0, 10, true),
        ];
    }
}
