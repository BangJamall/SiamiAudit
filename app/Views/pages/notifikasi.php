<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="main-content">
    <h2 class="notif-header">Notifikasi Aktivitas</h2>

    <button id="refresh-btn" class="btn btn-primary mb-3">Refresh Notifikasi</button>
    
    <div id="loading" style="display:none; color:#666; margin-bottom:15px;">Loading notifikasi...</div>

    <div id="notifikasi-container">
        <!-- Notifikasi akan dimuat di sini -->
    </div>

    <style>
        .notif-item {
            background-color: #f0f8ff;
            border-left: 5px solid #007bff;
            padding: 10px 15px;
            margin-bottom: 10px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            border-radius: 4px;
        }
        .notif-waktu {
            font-size: 0.8em;
            color: #666;
            margin-top: 5px;
        }
        .notif-header {
            margin-bottom: 20px;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const container = document.getElementById('notifikasi-container');
            const loadingText = document.getElementById('loading');
            const refreshBtn = document.getElementById('refresh-btn');

            function formatWaktuDenganTimezone(dateString) {
                const date = new Date(dateString);
                return date.toLocaleString('id-ID', { timeZone: 'Asia/Jakarta' });
            }

            async function loadNotifikasi() {
                loadingText.style.display = 'block';
                try {
                    const response = await fetch('<?= base_url('notifikasi/getNotifikasi') ?>');
                    if (!response.ok) throw new Error('Gagal mengambil data notifikasi');
                    const data = await response.json();

                    container.innerHTML = '';
                    if (data.length === 0) {
                        container.innerHTML = '<p>Tidak ada notifikasi.</p>';
                    } else {
                        data.forEach(notif => {
                            const div = document.createElement('div');
                            div.classList.add('notif-item');
                            div.innerHTML = `
                                <div>${notif.pesan}</div>
                                <div class="notif-waktu">${formatWaktuDenganTimezone(notif.waktu)}</div>
                            `;
                            container.appendChild(div);
                        });
                    }
                } catch (err) {
                    container.innerHTML = `<p style="color:red;">Error: ${err.message}</p>`;
                } finally {
                    loadingText.style.display = 'none';
                }
            }

            refreshBtn.addEventListener('click', loadNotifikasi);
            setInterval(loadNotifikasi, 10000); // Refresh otomatis setiap 10 detik
            loadNotifikasi();
        });
    </script>
</div>
<?= $this->endSection() ?>
