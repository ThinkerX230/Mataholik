<?php
// Mesin inferensi: forward chaining (rule propositional) + Certainty Factor.
const AMBANG_ADA    = 0.4; // jawaban >= "Mungkin" dianggap gejala hadir (memicu rule propositional)
const AMBANG_TOLAK  = 0.6; // jawaban >= "Kemungkinan Besar" pada gejala ber-CF -0.8/-1 => penyakit ditolak

/** @param array $jawaban [kode_gejala => cf_user (0..1)] hanya gejala yang diisi */
function diagnosa(PDO $db, array $jawaban): array {
    $penyakit = $db->query('SELECT kode,nama FROM penyakit ORDER BY kode')->fetchAll();
    $cfRule   = $db->query('SELECT penyakit_kode p, gejala_kode g, cf FROM cf_rule')->fetchAll();
    $rules    = $db->query('SELECT id, gejala, penyakit_kode p FROM rule ORDER BY id')->fetchAll();
    $namaG    = $db->query('SELECT kode,nama FROM gejala')->fetchAll(PDO::FETCH_KEY_PAIR);

    $out = [];
    foreach ($penyakit as $p) {
        $out[$p['kode']] = ['kode' => $p['kode'], 'nama' => $p['nama'], 'cf' => 0.0, 'ditolak' => false,
                            'alasan' => [], 'kontribusi' => [], 'rules' => []];
    }

    // 1) Hitung CF tiap penyakit: CF(gejala) = CF_pakar x CF_user, lalu dikombinasikan.
    $pos = $neg = array_fill_keys(array_keys($out), 0.0);
    foreach ($cfRule as $r) {
        $u = $jawaban[$r['g']] ?? 0;
        if ($u <= 0 || !isset($out[$r['p']])) continue;
        $v = $r['cf'] * $u;
        $k = $r['p'];
        if ($v > 0) $pos[$k] += $v * (1 - $pos[$k]);
        else        $neg[$k] += $v * (1 + $neg[$k]);
        $out[$k]['kontribusi'][] = ['gejala' => $r['g'], 'nama' => $namaG[$r['g']] ?? $r['g'],
                                    'user' => $u, 'pakar' => (float)$r['cf'], 'cf' => round($v, 4)];
        // 2) Aturan penolakan (CF pakar -0.8 / -1)
        if ($r['cf'] <= -0.8 && $u >= AMBANG_TOLAK) {
            $out[$k]['ditolak'] = true;
            $out[$k]['alasan'][] = ($namaG[$r['g']] ?? $r['g']) . ' (' . $r['g'] . ')';
        }
    }
    foreach ($out as $k => &$o) {
        $den = 1 - min(abs($pos[$k]), abs($neg[$k]));
        $o['cf'] = $den > 0 ? round(($pos[$k] + $neg[$k]) / $den, 4) : 0.0;
    }
    unset($o);

    // 3) Forward chaining: rule terpicu jika semua gejala pada premis hadir.
    $terpicu = [];
    foreach ($rules as $r) {
        $g = explode(',', $r['gejala']);
        $ok = true;
        foreach ($g as $x) if (($jawaban[$x] ?? 0) < AMBANG_ADA) { $ok = false; break; }
        if ($ok && !$out[$r['p']]['ditolak']) {
            $out[$r['p']]['rules'][] = (int)$r['id'];
            $terpicu[] = ['id' => (int)$r['id'], 'gejala' => $g, 'penyakit' => $r['p']];
        }
    }

    // 4) Urutkan penyakit yang tidak ditolak & CF > 0.
    $urut = array_keys(array_filter($out, fn($o) => !$o['ditolak'] && $o['cf'] > 0));
    usort($urut, fn($a, $b) => $out[$b]['cf'] <=> $out[$a]['cf']);

    // Diagnosis utama: CF tertinggi di antara penyakit yang minimal satu rule-nya terpicu.
    $utama = null;
    foreach ($urut as $k) if ($out[$k]['rules']) { $utama = $k; break; }

    return ['penyakit' => $out, 'urut' => $urut, 'utama' => $utama, 'terpicu' => $terpicu];
}
