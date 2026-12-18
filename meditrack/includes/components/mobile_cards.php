<div class="mobile-only" style="display:none;">

    <div class="mobile-feed">

        <!-- Tanggal & judul halaman -->
        <div>
            <p style="margin:0;font-size:10px;color:#64748B;letter-spacing:.04em;text-transform:uppercase;">
                <?= htmlspecialchars($tanggalFormatted) ?>
            </p>
            <h1 style="margin:.2rem 0 0;font-size:1.35rem;font-weight:600;color:#fff;letter-spacing:-.02em;">
                Ringkasan Harian
            </h1>
        </div>

        <!-- Kartu gula (hero) -->
        <div class="bubble bubble-accent" style="padding:1.25rem;">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;">
                <div>
                    <p style="margin:0;font-size:10px;font-weight:500;color:rgba(153,246,228,.8);text-transform:uppercase;letter-spacing:.08em;">Pemantau Gula</p>
                    <div style="display:flex;align-items:baseline;gap:.4rem;margin-top:.35rem;">
                        <span style="font-size:2.4rem;font-weight:600;color:#fff;line-height:1;letter-spacing:-.03em;"><?= fmt_angka($data['gula_sdt']) ?></span>
                        <span style="font-size:12px;color:rgba(204,251,241,.7);">sdt</span>
                    </div>
                    <p style="margin:.35rem 0 0;font-size:11px;color:rgba(204,251,241,.6);"><?= $data['gula_gram'] > 0 ? 'Sudah ada catatan hari ini.' : 'Belum ada konsumsi yang dicatat.' ?></p>
                </div>
                <div style="width:38px;height:38px;border-radius:14px;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.1);display:flex;align-items:center;justify-content:center;color:#F9A8D4;">
                    <i data-lucide="candy" style="width:18px;height:18px;"></i>
                </div>
            </div>
            <div style="margin-top:1rem;">
                <div style="display:flex;justify-content:space-between;font-size:10px;color:rgba(204,251,241,.7);margin-bottom:.4rem;">
                    <span>Acuan 50 g/hari</span>
                    <span style="color:#fff;font-weight:500;"><?= fmt_angka($data['gula_sdt']) ?> / <?= fmt_angka($data['gula_max']) ?> sdt</span>
                </div>
                <div style="width:100%;height:5px;background:rgba(0,0,0,.3);border-radius:99px;overflow:hidden;">
                    <div style="height:100%;width:<?= pct($data['gula_sdt'], $data['gula_max']) ?>%;background:linear-gradient(90deg,#5EEAD4,#A7F3D0);border-radius:99px;"></div>
                </div>
            </div>
        </div>

        <!-- Statistik: horizontal snap -->
        <div>
            <p style="margin:0 0 .5rem;font-size:10px;color:#64748B;text-transform:uppercase;letter-spacing:.08em;">Aktivitas Hari Ini</p>
            <div class="h-scroll">
                <?php
                $stats = [
                    ['label' => 'Kalori',  'val' => $data['kalori'],  'max' => $data['kalori_max'],  'unit' => 'kkal', 'icon' => 'flame',      'color' => '#FDBA74'],
                    ['label' => 'Langkah', 'val' => $data['langkah'], 'max' => $data['langkah_max'], 'unit' => '',     'icon' => 'footprints', 'color' => '#5EEAD4'],
                    ['label' => 'Air',     'val' => $data['air'],     'max' => $data['air_max'],     'unit' => 'L',    'icon' => 'droplet',    'color' => '#7DD3FC'],
                ];
                foreach ($stats as $s): ?>
                <div class="bubble" style="min-width:148px;padding:1rem;">
                    <div style="display:flex;justify-content:space-between;align-items:center;">
                        <span style="font-size:10px;color:#94A3B8;font-weight:500;"><?= $s['label'] ?></span>
                        <i data-lucide="<?= $s['icon'] ?>" style="width:14px;height:14px;color:<?= $s['color'] ?>;"></i>
                    </div>
                    <div style="margin-top:.75rem;">
                        <div style="display:flex;align-items:baseline;gap:.25rem;">
                            <span style="font-size:1.25rem;font-weight:600;color:#fff;"><?= fmt_angka($s['val']) ?></span>
                            <span style="font-size:10px;color:#64748B;">/ <?= fmt_angka($s['max']) ?> <?= $s['unit'] ?></span>
                        </div>
                        <div style="width:100%;height:3px;background:rgba(255,255,255,.08);border-radius:99px;margin-top:.5rem;overflow:hidden;">
                            <div style="height:100%;width:<?= pct($s['val'], $s['max']) ?>%;background:<?= $s['color'] ?>;border-radius:99px;"></div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Nutrisi -->
        <div class="bubble bubble-violet" style="padding:1.15rem;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:.75rem;">
                <h2 style="margin:0;font-size:12px;font-weight:600;color:#fff;">Target Nutrisi</h2>
                <span style="font-size:10px;color:rgba(196,181,253,.75);">Harian</span>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:.6rem;">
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
                <div style="display:flex;align-items:center;gap:.5rem;padding:.55rem;border-radius:14px;background:rgba(0,0,0,.15);border:1px solid rgba(255,255,255,.04);">
                    <svg viewBox="0 0 36 36" style="width:30px;height:30px;transform:rotate(-90deg);flex-shrink:0;">
                        <circle cx="18" cy="18" r="15.9" stroke="rgba(255,255,255,.1)" stroke-width="3" fill="none"/>
                        <circle cx="18" cy="18" r="15.9" stroke="<?= $n['color'] ?>" stroke-width="3" fill="none" stroke-dasharray="<?= $dash ?> 100" stroke-linecap="round"/>
                    </svg>
                    <div>
                        <p style="margin:0;font-size:10px;color:#CBD5E1;font-weight:500;"><?= $n['label'] ?></p>
                        <p style="margin:0;font-size:10px;color:#94A3B8;"><?= fmt_angka($n['val']) ?>/<?= $n['max'] ?>g</p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Grafik tren -->
        <div class="bubble" style="padding:1.15rem;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:.75rem;">
                <div>
                    <h2 style="margin:0;font-size:12px;font-weight:600;color:#fff;">Tren Kalori</h2>
                    <p style="margin:.1rem 0 0;font-size:10px;color:#64748B;">7 hari terakhir</p>
                </div>
                <span style="font-size:10px;color:#CBD5E1;background:rgba(255,255,255,.05);padding:.3rem .6rem;border-radius:10px;">7 hari: <?= fmt_angka(array_sum(array_column($grafik, 'kalori'))) ?> kkal</span>
            </div>
            <div style="height:88px;display:flex;align-items:flex-end;justify-content:space-between;gap:.4rem;">
                <?php
                $days = array_column($grafik, 'hari');
                $kal = array_column($grafik, 'kalori');
                $puncak = max(1, max($kal));
                $heights = array_map(fn($v) => round($v / $puncak * 100), $kal);
                foreach ($days as $i => $d):
                    $active = $i === 6;
                ?>
                <div style="display:flex;flex-direction:column;align-items:center;gap:.3rem;flex:1;height:100%;justify-content:flex-end;">
                    <div style="width:100%;max-width:18px;height:100%;background:<?= $active ? 'rgba(45,212,191,.2)' : 'rgba(255,255,255,.06)' ?>;border-radius:99px;position:relative;overflow:hidden;display:flex;align-items:flex-end;">
                        <div style="width:100%;height:<?= $heights[$i] ?>%;background:<?= $active ? '#5EEAD4' : 'rgba(94,234,212,.8)' ?>;border-radius:99px;"></div>
                    </div>
                    <span style="font-size:9px;color:<?= $active ? '#5EEAD4' : '#64748B' ?>;font-weight:<?= $active ? '600' : '400' ?>;"><?= $d ?></span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Aktivitas empty -->
        <div class="bubble" style="padding:1.15rem;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:.75rem;">
                <h2 style="margin:0;font-size:12px;font-weight:600;color:#fff;">Aktivitas Terakhir</h2>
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
            <div class="mobile-sheet" style="display:flex;flex-direction:column;align-items:center;text-align:center;padding:1rem .5rem;">
                <div style="width:34px;height:34px;border-radius:12px;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);display:flex;align-items:center;justify-content:center;color:#94A3B8;margin-bottom:.5rem;">
                    <i data-lucide="inbox" style="width:15px;height:15px;"></i>
                </div>
                <p style="margin:0;font-size:11px;color:#CBD5E1;font-weight:500;">Belum ada catatan hari ini</p>
                <p style="margin:.2rem 0 0;font-size:10px;color:#64748B;">Ketuk ikon chat di kanan bawah untuk konsultasi.</p>
            </div>
            <?php endif; ?>
        </div>

    </div>

    <!-- FAB: Chat / Konsultasi -->
    <a href="konsultasi.php" class="fab" aria-label="Konsultasi" style="text-decoration:none;">
        <i data-lucide="message-circle" style="width:22px;height:22px;"></i>
    </a>
</div>