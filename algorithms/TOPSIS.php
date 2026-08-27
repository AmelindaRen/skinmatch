<?php
/**
 * TOPSIS (Technique for Order of Preference by Similarity to Ideal Solution)
 * Perankingan alternatif berdasarkan jarak ideal
 */

class TOPSIS {

    /**
     * Lakukan perankingan TOPSIS
     * 
     * @param array $normalizedMatrix Matriks ternormalisasi SAW [altId][kritId] = r_ij
     * @param array $weights Bobot AHP [kritId] = w_j
     * @return array Hasil ranking [altId => ['vi' => float, 'd_plus' => float, 'd_minus' => float, 'rank' => int]]
     */
    public static function rank($normalizedMatrix, $weights) {
        if (empty($normalizedMatrix) || empty($weights)) return [];

        $kriteriaIds = array_keys($weights);

        // =============================================
        // LANGKAH 1: Matriks ternormalisasi terbobot (Y)
        // y_ij = w_j × r_ij
        // =============================================
        $weighted = [];
        foreach ($normalizedMatrix as $altId => $row) {
            foreach ($kriteriaIds as $kId) {
                $r = $row[$kId] ?? 0;
                $w = $weights[$kId] ?? 0;
                $weighted[$altId][$kId] = $w * $r;
            }
        }

        // =============================================
        // LANGKAH 2: Solusi ideal positif (A+) dan negatif (A-)
        // Semua kriteria bersifat benefit
        // =============================================
        $idealPositive = [];
        $idealNegative = [];

        foreach ($kriteriaIds as $kId) {
            $values = [];
            foreach ($weighted as $row) {
                $values[] = $row[$kId] ?? 0;
            }
            $idealPositive[$kId] = max($values);
            $idealNegative[$kId] = min($values);
        }

        // =============================================
        // LANGKAH 3: Jarak Euclidean
        // D+ = sqrt( Σ (y_ij - A+_j)² )
        // D- = sqrt( Σ (y_ij - A-_j)² )
        // =============================================
        $distances = [];
        foreach ($weighted as $altId => $row) {
            $sumPlus = 0;
            $sumMinus = 0;

            foreach ($kriteriaIds as $kId) {
                $y = $row[$kId] ?? 0;
                $sumPlus += pow($y - $idealPositive[$kId], 2);
                $sumMinus += pow($y - $idealNegative[$kId], 2);
            }

            $distances[$altId] = [
                'd_plus' => sqrt($sumPlus),
                'd_minus' => sqrt($sumMinus),
            ];
        }

        // =============================================
        // LANGKAH 4: Nilai preferensi (Vi)
        // Vi = D- / (D- + D+)
        // =============================================
        $result = [];
        foreach ($distances as $altId => $d) {
            $denominator = $d['d_minus'] + $d['d_plus'];
            $vi = ($denominator > 0) ? $d['d_minus'] / $denominator : 0;

            $result[$altId] = [
                'vi' => $vi,
                'd_plus' => $d['d_plus'],
                'd_minus' => $d['d_minus'],
            ];
        }

        // =============================================
        // LANGKAH 5: Urutkan berdasarkan Vi (descending) → ranking
        // =============================================
        uasort($result, function($a, $b) {
            return $b['vi'] <=> $a['vi'];
        });

        $rank = 1;
        foreach ($result as &$item) {
            $item['rank'] = $rank++;
        }

        return [
            'ranking' => $result,
            'weighted_matrix' => $weighted,
            'ideal_positive' => $idealPositive,
            'ideal_negative' => $idealNegative,
        ];
    }
}
