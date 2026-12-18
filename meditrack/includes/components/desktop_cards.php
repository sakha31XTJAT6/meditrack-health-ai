<div class="desktop-only" style="margin-top:1.5rem;">
    <div style="display:grid;grid-template-columns:repeat(12,1fr);gap:1.25rem;">

        <!-- Gula: 7 kolom -->
        <div class="bubble bubble-accent" style="grid-column:span 7;padding:1.75rem;display:flex;flex-direction:column;justify-content:space-between;">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;">
                <div>
                    <p style="margin:0;font-size:11px;font-weight:500;color:rgba(153,246,228,.8);text-transform:uppercase;letter-spacing:.08em;">Pemantau Gula Hari Ini</p>
                    <div style="display:flex;align-items:baseline;gap:.5rem;margin-top:.5rem;">
                        <span style="font-size:3rem;font-weight:600;color:#fff;letter-spacing:-.03em;line-height:1;"><?= fmt_angka($data['gula_sdt']) ?></span>
                        <span style="font-size:13px;color:rgba(204,251,241,.7);">sendok teh</span>
                    </div>
                    <p style="margin:.4rem 0 0;font-size:12px;color:rgba(204,251,241,.6);"><?= $data['gula_gram'] > 0 ? 'Sudah ada catatan hari ini.' : 'Belum ada konsumsi yang dicatat.' ?></p>
                </div>
                <div style="width:44px;height:44px;border-radius:16px;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.1);display:flex;align-items:center;justify-content:center;color:#F9A8D4;">
                    <i data-lucide="candy" style="width:20px;height:20px;"></i>
                </div>
            </div>
            <div style="margin-top:1.5rem;">
                <div style="display:flex;justify-content:space-between;font-size:11px;color:rgba(204,251,241,.7);margin-bottom:.5rem;">
                    <span>Acuan umum 50 g gula bebas/hari</span>
                    <span style="color:#fff;font-weight:500;"><?= fmt_angka($data['gula_sdt']) ?> / <?= fmt_angka($data['gula_max']) ?> sdt</span>
                </div>
                <div style="width:100%;height:6px;background:rgba(0,0,0,.3);border-radius:99px;overflow:hidden;">
                    <div style="height:100%;width:<?= pct($data['gula_sdt'], $data['gula_max']) ?>%;background:linear-gradient(90deg,#5EEAD4,#A7F3D0);border-radius:99px;"></div>
                </div>
            </div>
        </div>

        <!-- Nutrisi: 5 kolom -->
        <div class="bubble bubble-violet" style="grid-column:span 5;padding:1.5rem;display:flex;flex-direction:column;justify-content:space-between;">
            <div style="display:flex;justify-content:space-between;align-items:center;">
                <h2 style="margin:0;font-size:13px;font-weight:600;color:#fff;">Target Nutrisi</h2>
                <span style="font-size:11px;color:rgba(196,181,253,.75);">Harian</span>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:.75rem;margin:auto 0;padding:.75rem 0;">
                <?php
                $nutrisi = [
                    ['label' => 'Protein', 'val' => $data['protein'], 'max' => $data['protein_max'], 'color' => '#5eead4'],
                    ['label' => 'Karbo',   'val' => $data['karbo'],   'max' => $data['karbo_max'],   'color' => '#93c5fd'],
                    ['label' => 'Lemak',   'val' => $data['lemak'],   'max' => $data['lemak_max'],   'color' => '#fcd34d'],
                    ['label' => 'Gula',    'val' => $data['gula_gram'], 'max' => $data['gula_gram_max'], 'color' => '#f9a8d4'],
                ];
                foreach ($nutrisi as $n):
                    $dash = pct($n['val'], $n['max']);
                ?>
                <div style="display:flex;align-items:center;gap:.75rem;padding:.65rem;border-radius:16px;background:rgba(0,0,0,.15);border:1px solid rgba(255,255,255,.04);">
                    <svg viewBox="0 0 36 36" style="width:38px;height:38px;transform:rotate(-90deg);flex-shrink:0;">
                        <circle cx="18" cy="18" r="15.9" stroke="rgba(255,255,255,.1)" stroke-width="3" fill="none"/>
                        <circle cx="18" cy="18" r="15.9" stroke="<?= $n['color'] ?>" stroke-width="3" fill="none" stroke-dasharray="<?= $dash ?> 100" stroke-linecap="round"/>
                    </svg>
                    <div>
                        <p style="margin:0;font-size:11px;color:#CBD5E1;font-weight:500;"><?= $n['label'] ?></p>
                        <p style="margin:0;font-size:11px;color:#94A3B8;"><?= fmt_angka($n['val']) ?> / <?= $n['max'] ?>g</p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- 3 Stat kecil: masing-masing 4 kolom -->
        <?php
        $stats = [
            ['label' => 'Kalori', 'val' => $data['kalori'], 'max' => $data['kalori_max'], 'unit' => 'kkal', 'icon' => 'flame', 'color' => '#FDBA74'],
            ['label' => 'Langkah Kaki', 'val' => $data['langkah'], 'max' => $data['langkah_max'], 'unit' => '', 'icon' => 'footprints', 'color' => '#5EEAD4'],
            ['label' => 'Air Minum', 'val' => $data['air'], 'max' => $data['air_max'], 'unit' => 'L', 'icon' => 'droplet', 'color' => '#7DD3FC'],
        ];
        foreach ($stats as $s): ?>
        <div class="bubble" style="grid-column:span 4;padding:1.25rem;display:flex;flex-direction:column;justify-content:space-between;">
            <div style="display:flex;justify-content:space-between;align-items:center;">
                <span style="font-size:11px;color:#94A3B8;font-weight:500;"><?= $s['label'] ?></span>
                <i data-lucide="<?= $s['icon'] ?>" style="width:16px;height:16px;color:<?= $s['color'] ?>;"></i>
            </div>
            <div style="margin-top:1rem;">
                <div style="display:flex;align-items:baseline;gap:.25rem;">
                    <span style="font-size:1.5rem;font-weight:600;color:#fff;"><?= fmt_angka($s['val']) ?></span>
                    <span style="font-size:11px;color:#64748B;">/ <?= fmt_angka($s['max']) ?> <?= $s['unit'] ?></span>
                </div>
                <div style="width:100%;height:4px;background:rgba(255,255,255,.08);border-radius:99px;margin-top:.75rem;overflow:hidden;">
                    <div style="height:100%;width:<?= pct($s['val'], $s['max']) ?>%;background:<?= $s['color'] ?>;border-radius:99px;"></div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>

        <!-- Grafik: 7 kolom -->
        <div class="bubble" style="grid-column:span 7;padding:1.5rem;display:flex;flex-direction:column;justify-content:space-between;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;">
                <div>
                    <h2 style="margin:0;font-size:13px;font-weight:600;color:#fff;">Tren Asupan Kalori</h2>
                    <p style="margin:.15rem 0 0;font-size:11px;color:#64748B;">7 hari terakhir</p>
                </div>
                <select style="font-size:11px;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);border-radius:12px;padding:.4rem .65rem;color:#CBD5E1;outline:none;">
                    <option style="background:#0F172A;">7 Hari Terakhir</option>
                </select>
            </div>
            <div style="height:140px;display:flex;align-items:flex-end;justify-content:space-between;gap:.5rem;">
                <?php
                $days = array_column($grafik, 'hari');
                $kal = array_column($grafik, 'kalori');
                $puncak = max(1, max($kal));
                $heights = array_map(fn($v) => round($v / $puncak * 100), $kal);
                foreach ($days as $i => $d):
                    $active = $i === 6;
                ?>
                <div style="display:flex;flex-direction:column;align-items:center;gap:.4rem;flex:1;height:100%;justify-content:flex-end;">
                    <div style="width:100%;max-width:24px;height:100%;background:<?= $active ? 'rgba(45,212,191,.2)' : 'rgba(255,255,255,.06)' ?>;border-radius:99px;position:relative;overflow:hidden;display:flex;align-items:flex-end;<?= $active ? 'box-shadow:0 0 0 1px rgba(94,234,212,.3);' : '' ?>">
                        <div style="width:100%;height:<?= $heights[$i] ?>%;background:<?= $active ? '#5EEAD4' : 'rgba(94,234,212,.8)' ?>;border-radius:99px;"></div>
                    </div>
                    <span style="font-size:10px;color:<?= $active ? '#5EEAD4' : '#64748B' ?>;font-weight:<?= $active ? '600' : '400' ?>;"><?= $d ?></span>
                </div>
                <?php endforeach; ?>
            </div>
            <div style="border-top:1px solid rgba(255,255,255,.06);padding-top:.75rem;margin-top:1rem;display:flex;justify-content:space-between;font-size:11px;">
                <span style="color:#64748B;">Total 7 hari</span>
                <span style="color:#E2E8F0;font-weight:500;"><?= number_format(array_sum($kal), 0, ',', '.') ?> kkal</span>
            </div>
        </div>

        <!-- Aktivitas: 5 kolom -->
        <div class="bubble" style="grid-column:span 5;padding:1.5rem;display:flex;flex-direction:column;justify-content:space-between;">
            <div style="display:flex;justify-content:space-between;align-items:center;">
                <div>
                    <h2 style="margin:0;font-size:13px;font-weight:600;color:#fff;">Aktivitas Terakhir</h2>
                    <p style="margin:.15rem 0 0;font-size:11px;color:#64748B;">Catatan hari ini</p>
                </div>
                <a href="aktivitas.php" style="font-size:11px;color:#5EEAD4;text-decoration:none;">Semua</a>
            </div>
            <?php if ($data['aktivitas']): ?>
            <div style="flex:1;margin:.75rem 0;">
                <?php foreach ($data['aktivitas'] as $a): ?>
                <div style="padding:.6rem .75rem;margin-bottom:.4rem;border-radius:14px;background:rgba(0,0,0,.15);border:1px solid rgba(255,255,255,.05);">
                    <p style="margin:0;font-size:12px;color:#CBD5E1;font-weight:500;"><?= htmlspecialchars($a['judul']) ?></p>
                    <p style="margin:.15rem 0 0;font-size:11px;color:#64748B;"><?= date('H:i', strtotime($a['dibuat'])) ?> · <?= fmt_angka($a['jarak']) ?> km · <?= (int)$a['menit'] ?> mnt · <?= fmt_angka($a['kalori']) ?> kkal</p>
                </div>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <div style="flex:1;display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;padding:1.5rem 1rem;margin:.75rem 0;border-radius:20px;background:rgba(0,0,0,.15);border:1px solid rgba(255,255,255,.05);">
                <div style="width:40px;height:40px;border-radius:14px;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);display:flex;align-items:center;justify-content:center;color:#94A3B8;margin-bottom:.75rem;">
                    <i data-lucide="inbox" style="width:18px;height:18px;"></i>
                </div>
                <p style="margin:0;font-size:12px;color:#CBD5E1;font-weight:500;">Belum ada catatan hari ini</p>
                <p style="margin:.25rem 0 0;font-size:11px;color:#64748B;max-width:200px;">Mulai dari tombol catat baru di atas.</p>
                <div style="display:flex;flex-wrap:wrap;justify-content:center;gap:.4rem;margin-top:1rem;">
                    <button style="padding:.35rem .65rem;border-radius:12px;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);font-size:11px;color:#CBD5E1;cursor:pointer;">Makanan</button>
                    <button style="padding:.35rem .65rem;border-radius:12px;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);font-size:11px;color:#CBD5E1;cursor:pointer;">Air Minum</button>
                    <button style="padding:.35rem .65rem;border-radius:12px;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);font-size:11px;color:#CBD5E1;cursor:pointer;">Aktivitas</button>
                </div>
            </div>
            <?php endif; ?>
        </div>

    </div>
</div>