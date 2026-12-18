<?php
require_once __DIR__ . '/includes/config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#070B14">
    <title>Konsultasi — <?= htmlspecialchars($brand['name']) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://unpkg.com/lucide@0.468.0/dist/umd/lucide.min.js"></script>
    <link rel="stylesheet" href="assets/css/pages/konsultasi.css">
    <link rel="stylesheet" href="assets/css/desktop.css" media="screen and (min-width: 769px)">
</head>
<body>
    <div class="layout">
        <?php include __DIR__ . '/includes/layout/sidebar.php'; ?>

        <main class="main">
            <div class="container">

                <!-- ================= DESKTOP ================= -->
                <div class="desktop-only">
                    <div class="ai-shell">
                        <div class="ai-topbar">
                            <div class="ai-topbar-title">
                                <div class="badge-ico">
                                    <i data-lucide="sparkles" style="width:16px;height:16px;"></i>
                                </div>
                                <div>
                                    <strong>Asisten MediTrack AI</strong>
                                    <span>Online · siap membantu</span>
                                </div>
                            </div>
                            <div class="ai-topbar-actions">
                                <button class="ai-icon-btn" onclick="resetPercakapan()" title="Percakapan baru">
                                    <i data-lucide="plus" style="width:15px;height:15px;"></i>
                                </button>
                                <a href="pengaturan.php" class="ai-icon-btn" title="Pengaturan">
                                    <i data-lucide="settings" style="width:15px;height:15px;"></i>
                                </a>
                            </div>
                        </div>

                        <div class="ai-stream" id="aiStream">
                            <div class="ai-welcome" id="aiWelcome">
                                <div class="ai-welcome-logo">
                                    <i data-lucide="sparkles" style="width:24px;height:24px;"></i>
                                </div>
                                <h2>Ada yang ingin kamu tanyakan?</h2>
                                <p>Tanyakan seputar pola makan, aktivitas, gula darah, tidur, atau data kesehatan harianmu.</p>
                            </div>
                        </div>

                        <div class="ai-typing" id="aiTyping">
                            <div class="ai-dots"><span></span><span></span><span></span></div>
                            Asisten sedang menyusun jawaban...
                        </div>

                        <div class="ai-composer-wrap">
                            <div class="ai-suggest" id="aiSuggest">
                                <button class="ai-chip" onclick="sendChip('Tips tidur sehat')">Tips tidur sehat</button>
                                <button class="ai-chip" onclick="sendChip('Cara menurunkan gula darah')">Turunkan gula darah</button>
                                <button class="ai-chip" onclick="sendChip('Rekomendasi olahraga ringan')">Olahraga ringan</button>
                                <button class="ai-chip" onclick="sendChip('Cara membaca tekanan darah')">Baca tekanan darah</button>
                            </div>

                            <form class="ai-composer" onsubmit="return kirimPesan(event)">
                                <textarea id="aiInput" rows="1" placeholder="Tulis pertanyaanmu..." oninput="autoGrow(this)" onkeydown="handleKey(event)"></textarea>
                                <button class="ai-send-btn" id="aiSendBtn" type="submit" aria-label="Kirim" disabled>
                                    <i data-lucide="arrow-up" style="width:18px;height:18px;"></i>
                                </button>
                            </form>
                            <div class="ai-footnote">
                                Jawaban asisten bersifat informatif dan bukan pengganti diagnosis medis.
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ================= MOBILE ================= -->
                <div class="mobile-only" style="display:none;">
                    <?php include __DIR__ . '/includes/layout/mobile_appbar.php'; ?>

                    <div class="ai-shell">
                        <div class="ai-stream" id="aiStreamM">
                            <div class="ai-welcome" id="aiWelcomeM">
                                <div class="ai-welcome-logo">
                                    <i data-lucide="sparkles" style="width:24px;height:24px;"></i>
                                </div>
                                <h2>Ada yang ingin kamu tanyakan?</h2>
                                <p>Tanyakan seputar pola makan, aktivitas, gula darah, tidur, atau data kesehatan harianmu.</p>
                            </div>
                        </div>

                        <div class="ai-typing" id="aiTypingM">
                            <div class="ai-dots"><span></span><span></span><span></span></div>
                            Asisten sedang menyusun jawaban...
                        </div>

                        <div class="ai-composer-wrap">
                            <div class="ai-suggest" id="aiSuggestM">
                                <button class="ai-chip" onclick="sendChip('Tips tidur sehat')">Tips tidur sehat</button>
                                <button class="ai-chip" onclick="sendChip('Cara menurunkan gula darah')">Turunkan gula darah</button>
                                <button class="ai-chip" onclick="sendChip('Rekomendasi olahraga ringan')">Olahraga ringan</button>
                            </div>

                            <form class="ai-composer" onsubmit="return kirimPesan(event)">
                                <textarea id="aiInputM" rows="1" placeholder="Tulis pertanyaanmu..." oninput="autoGrow(this)" onkeydown="handleKey(event)"></textarea>
                                <button class="ai-send-btn" id="aiSendBtnM" type="submit" aria-label="Kirim" disabled>
                                    <i data-lucide="arrow-up" style="width:18px;height:18px;"></i>
                                </button>
                            </form>
                            <div class="ai-footnote">
                                Jawaban asisten bersifat informatif, bukan diagnosis medis.
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </main>
    </div>

    <?php include __DIR__ . '/includes/layout/mobile_nav.php'; ?>
    <?php include __DIR__ . '/includes/components/analisis_card.php'; ?>

    <script>
        lucide.createIcons();

        let riwayat = [];
        let menunggu = false;

        function isMobileView() {
            return window.matchMedia('(max-width: 768px)').matches;
        }

        function els() {
            const m = isMobileView();
            return {
                stream: document.getElementById(m ? 'aiStreamM' : 'aiStream'),
                welcome: document.getElementById(m ? 'aiWelcomeM' : 'aiWelcome'),
                typing: document.getElementById(m ? 'aiTypingM' : 'aiTyping'),
                input: document.getElementById(m ? 'aiInputM' : 'aiInput'),
                sendBtn: document.getElementById(m ? 'aiSendBtnM' : 'aiSendBtn'),
                suggest: document.getElementById(m ? 'aiSuggestM' : 'aiSuggest'),
            };
        }

        function autoGrow(el) {
            el.style.height = 'auto';
            el.style.height = Math.min(el.scrollHeight, 120) + 'px';
            const e = els();
            if (e.sendBtn) e.sendBtn.disabled = el.value.trim().length === 0;
        }

        function handleKey(ev) {
            if (ev.key === 'Enter' && !ev.shiftKey) {
                ev.preventDefault();
                kirimPesan(ev);
            }
        }

        function appendPesan(role, text) {
            const e = els();
            if (e.welcome) e.welcome.style.display = 'none';

            const row = document.createElement('div');
            row.className = 'ai-msg ' + (role === 'user' ? 'user' : 'ai');

            if (role === 'user') {
                row.innerHTML = `
                    <div class="ai-msg-avatar me">${<?= json_encode($user['initial']) ?>}</div>
                    <div class="ai-msg-content"></div>
                `;
            } else {
                row.innerHTML = `
                    <div class="ai-msg-avatar ai"><i data-lucide="sparkles" style="width:13px;height:13px;"></i></div>
                    <div class="ai-msg-content"></div>
                `;
            }
            row.querySelector('.ai-msg-content').textContent = text;
            row.querySelector('.ai-msg-content').style.whiteSpace = 'pre-wrap';
            e.stream.appendChild(row);
            e.stream.scrollTop = e.stream.scrollHeight;
            lucide.createIcons();
        }

        function showTyping(show) {
            const e = els();
            e.typing.classList.toggle('show', show);
            if (show) e.stream.scrollTop = e.stream.scrollHeight;
        }

        function sendChip(text) {
            const e = els();
            e.input.value = text;
            autoGrow(e.input);
            kirimPesan(new Event('submit'));
        }

        function kirimPesan(ev) {
            if (ev && ev.preventDefault) ev.preventDefault();
            const e = els();
            const text = e.input.value.trim();
            if (!text || menunggu) return false;

            appendPesan('user', text);
            e.input.value = '';
            autoGrow(e.input);
            e.sendBtn.disabled = true;

            tanyaAI(text);
            return false;
        }

        async function tanyaAI(text) {
            const sesi = riwayat;
            sesi.push({ role: 'user', content: text });
            menunggu = true;
            showTyping(true);
            const f = new FormData();
            f.append('csrf', <?= json_encode($_SESSION['csrf']) ?>);
            f.append('pesan', JSON.stringify(sesi.slice(-9)));
            let balasan;
            try {
                const r = await fetch('api_konsultasi.php', { method: 'POST', body: f });
                const d = await r.json();
                if (!d.jawaban) throw new Error(d.error);
                balasan = d.jawaban;
                sesi.push({ role: 'assistant', content: balasan });
            } catch (x) {
                sesi.pop();
                balasan = x.message || 'Gagal menghubungi asisten. Coba lagi.';
            }
            // Abaikan jawaban dari percakapan yang sudah direset
            if (sesi !== riwayat) return;
            menunggu = false;
            showTyping(false);
            appendPesan('ai', balasan);
            autoGrow(els().input);
        }

        function resetPercakapan() {
            riwayat = [];
            menunggu = false;
            showTyping(false);
            const e = els();
            e.stream.innerHTML = '';
            if (e.welcome) {
                e.welcome.style.display = 'block';
                e.stream.appendChild(e.welcome);
            } else {
                // recreate welcome
                const w = document.createElement('div');
                w.className = 'ai-welcome';
                w.id = isMobileView() ? 'aiWelcomeM' : 'aiWelcome';
                w.innerHTML = `
                    <div class="ai-welcome-logo"><i data-lucide="sparkles" style="width:24px;height:24px;"></i></div>
                    <h2>Ada yang ingin kamu tanyakan?</h2>
                    <p>Tanyakan seputar pola makan, aktivitas, gula darah, tidur, atau data kesehatan harianmu.</p>
                `;
                e.stream.appendChild(w);
            }
            e.input.value = '';
            autoGrow(e.input);
            lucide.createIcons();
        }

        // Pastikan tombol kirim awalnya disabled
        document.addEventListener('DOMContentLoaded', () => {
            const btn = document.getElementById('aiSendBtn');
            const btnM = document.getElementById('aiSendBtnM');
            if (btn) btn.disabled = true;
            if (btnM) btnM.disabled = true;
        });
    </script>
</body>
</html>