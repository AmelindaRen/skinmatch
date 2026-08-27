<?php
/**
 * SAW (Simple Additive Weighting)
 * Normalisasi matriks keputusan
 */

class SAW {

    /**
     * Normalisasi benefit: r_ij = x_ij / max(x_j)
     * 
     * @param array $matrix Matriks keputusan [alternatif][kriteria] = nilai inversi posisi
     * @return array Matriks ternormalisasi [alternatif][kriteria] = nilai 0-1
     */
    public static function normalize($matrix) {
        if (empty($matrix)) return [];

        // Ambil semua kriteria (kolom)
        $kriteriaIds = [];
        foreach ($matrix as $row) {
            foreach (array_keys($row) as $k) {
                $kriteriaIds[$k] = true;
            }
        }
        $kriteriaIds = array_keys($kriteriaIds);

        // Cari nilai MAX untuk setiap kriteria (kolom)
        $maxValues = [];
        foreach ($kriteriaIds as $kId) {
            $maxValues[$kId] = 0;
            foreach ($matrix as $row) {
                $val = $row[$kId] ?? 0;
                if ($val > $maxValues[$kId]) {
                    $maxValues[$kId] = $val;
                }
            }
        }

        // Normalisasi benefit: r = x / max(x)
        $normalized = [];
        foreach ($matrix as $altId => $row) {
            foreach ($kriteriaIds as $kId) {
                $x = $row[$kId] ?? 0;
                $max = $maxValues[$kId];
                $normalized[$altId][$kId] = ($max > 0) ? $x / $max : 0;
            }
        }

        return $normalized;
    }
}
