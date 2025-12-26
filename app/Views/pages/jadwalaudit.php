<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<div class="main-content">
    <link rel="stylesheet" href="<?= base_url('CSS/kalender.css') ?>">
    <div class="calendar">
        <!-- Modal Lihat Jadwal -->
        <div id="jadwalModal" class="modal" style="display:none;">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 id="modalJudul">Detail Jadwal</h3>
                    <span class="close" onclick="closeModal()">&times;</span>
                </div>
                <div class="modal-body" id="modalIsi">
                    <!-- Isi detail jadwal muncul di sini -->
                </div>
                <div class="modal-footer">
                </div>
            </div>
        </div>

        <!-- Modal Tambah/Edit Jadwal -->
        <div id="tambahJadwalModal" class="modal" style="display:none;">
            <div class="modal-content" style="max-width: 500px;">
                <div class="modal-header">
                    <h3 id="modalFormJudul">Tambah Jadwal</h3>
                    <span class="close" onclick="closeTambahJadwalModal()">&times;</span>
                </div>
                <div class="modal-body">
                    <form id="formTambahJadwal">
                        <input type="hidden" id="jadwal_id" name="id">
                        <label>Nama Jadwal:</label>
                        <input type="text" id="nama_jadwal" name="nama_jadwal" required><br><br>

                        <label>Tanggal Mulai:</label>
                        <input type="date" id="tanggal_mulai" name="tanggal_mulai" required><br><br>

                        <label>Tanggal Berakhir:</label>
                        <input type="date" id="tanggal_berakhir" name="tanggal_berakhir" required><br><br>

                        <label>Deskripsi:</label>
                        <textarea id="deskripsi" name="deskripsi"></textarea><br><br>

                        <button type="submit">Simpan</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Kalender -->
        <div class="header">
            <button onclick="prevMonth()">❮</button>
            <h2 id="monthYear"></h2>
            <button onclick="nextMonth()">❯</button>
        </div>
        <div class="day-names">
            <div>Min</div>
            <div>Sen</div>
            <div>Sel</div>
            <div>Rab</div>
            <div>Kam</div>
            <div>Jum</div>
            <div>Sab</div>
        </div>
        <div class="days" id="calendarDays"></div>

        <div class="add-schedule-button">
            <button onclick="openTambahJadwalModal()">+ Tambah Jadwal</button>
        </div>
    </div>

    <script>
        let currentDate = new Date();
        let selectedJadwal = null;
        let tanggalAdaJadwal = [];

        // === 1️⃣ Fungsi untuk ambil data tanggal yang punya jadwal ===
        function loadTanggalJadwal(callback) {
            fetch('/getTanggalJadwal')
                .then(res => res.json())
                .then(data => {
                    tanggalAdaJadwal = data;
                    callback();
                })
                .catch(err => console.error('Gagal memuat tanggal jadwal:', err));
        }

        // === 2️⃣ Render kalender ===
        function renderCalendar(date) {
            const monthYear = document.getElementById("monthYear");
            const calendarDays = document.getElementById("calendarDays");
            const monthNames = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];

            let year = date.getFullYear();
            let month = date.getMonth();
            let firstDay = new Date(year, month, 1).getDay();
            let lastDate = new Date(year, month + 1, 0).getDate();

            monthYear.innerText = `${monthNames[month]} ${year}`;
            calendarDays.innerHTML = "";

            for (let i = 0; i < firstDay; i++) {
                calendarDays.innerHTML += `<div class="empty"></div>`;
            }

            for (let day = 1; day <= lastDate; day++) {
                const tanggalPenuh = `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
                const adaJadwal = tanggalAdaJadwal.includes(tanggalPenuh);
                const isToday = day === new Date().getDate() && month === new Date().getMonth() && year === new Date().getFullYear();
                const now = new Date();

                calendarDays.innerHTML += `
            <div 
                class="calendar-day ${isToday ? 'today-highlight' : ''}" 
                onclick="onDayClick(${day}, ${month}, ${year})"
                style="
                    background: ${adaJadwal ? '#ff6666ff' : 'none'};
                    border: ${isToday ? '2px solid #002e5fff' : 'none'};
                    color: ${isToday ? '#002e5fff' : 'inherit'};
                    font-weight: ${isToday ? 'bold' : 'normal'};
                    transition: all 0.2s ease;">
                <span class="tanggal-kecil">${day}</span>
                ${adaJadwal ? `<div class="jadwal-teks">Ada Jadwal</div>` : ''}
            </div>`;
            }
        }

        loadTanggalJadwal(() => {
            renderCalendar(currentDate);
        });


        function onDayClick(day, month, year) {
            const tanggal = `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
            fetch(`/jadwal/${tanggal}`)
                .then(res => res.json())
                .then(data => {
                    if (data.length) {
                        let isi = '';
                        data.forEach(jadwal => {
                            isi += `
            <div class="jadwal-item" style="display: flex; justify-content: space-between; align-items: flex-start; padding: 10px; border-bottom: 1px solid #ddd;">
                <div>
                    <h4 style="margin: 0 0 5px 0;">${jadwal.nama_jadwal}</h4>
                    <p style="margin: 0;"><strong>Tanggal Mulai:</strong> ${jadwal.tanggal_mulai}</p>
                    <p style="margin: 0;"><strong>Tanggal Berakhir:</strong> ${jadwal.tanggal_berakhir}</p>
                    <p style="margin: 0;"><strong>Deskripsi:</strong> ${jadwal.deskripsi}</p>
                </div>
                <div style="display: flex; flex-direction: column; gap: 5px; margin-left: 10px;">
                    <button onclick='editFromList(${JSON.stringify(jadwal)})' class="edit-btn">Edit</button>
                    <button onclick='hapusFromList(${jadwal.id})' class="delete-btn">Hapus</button>
                </div>
            </div>
        `;
                        });
                        document.getElementById("modalIsi").innerHTML = isi;
                    } else {
                        selectedJadwal = null;
                        document.getElementById("modalJudul").innerText = "Tidak ada jadwal";
                        document.getElementById("modalIsi").innerHTML = "<em>Tidak ada jadwal untuk tanggal ini.</em>";
                    }
                    document.getElementById("modalJudul").innerText = "Detail Jadwal";
                    document.getElementById("jadwalModal").style.display = "block";
                });
        }

        function closeModal() {
            document.getElementById("jadwalModal").style.display = "none";
        }

        function openTambahJadwalModal() {
            document.getElementById("modalFormJudul").innerText = "Tambah Jadwal";
            document.getElementById("formTambahJadwal").reset();
            document.getElementById("jadwal_id").value = "";
            document.getElementById("tambahJadwalModal").style.display = "block";
            closeModal();
        }

        function closeTambahJadwalModal() {
            document.getElementById("tambahJadwalModal").style.display = "none";
        }

        document.getElementById("formTambahJadwal").addEventListener("submit", function(e) {
            e.preventDefault();
            const id = document.getElementById("jadwal_id").value;
            const url = id ? `/kalender/editJadwal/${id}` : '/kalender/tambahJadwal';
            const formData = new FormData(this);

            fetch(url, {
                method: 'POST',
                body: formData
            }).then(res => res.json()).then(data => {
                if (data.success) {
                    alert(id ? "Jadwal berhasil diubah!" : "Jadwal berhasil ditambahkan!");
                    closeTambahJadwalModal();
                    renderCalendar(currentDate);
                } else {
                    alert("Terjadi kesalahan.");
                }
            });
        });

        function editFromList(jadwal) {
            // Set nilai-nilai ke form edit
            document.getElementById("modalFormJudul").innerText = "Edit Jadwal";
            document.getElementById("jadwal_id").value = jadwal.id;
            document.getElementById("nama_jadwal").value = jadwal.nama_jadwal;
            document.getElementById("tanggal_mulai").value = jadwal.tanggal_mulai;
            document.getElementById("tanggal_berakhir").value = jadwal.tanggal_berakhir;
            document.getElementById("deskripsi").value = jadwal.deskripsi;

            // Tampilkan modal edit
            document.getElementById("tambahJadwalModal").style.display = "block";
            document.getElementById("jadwalModal").style.display = "none";
        }

        function hapusFromList(id) {
            if (confirm("Yakin ingin menghapus jadwal ini?")) {
                fetch(`/hapusJadwal/${id}`, {
                        method: 'POST'
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            alert("Jadwal berhasil dihapus!");
                            document.getElementById("jadwalModal").style.display = "none";
                            renderCalendar(currentDate);
                        } else {
                            alert("Gagal menghapus jadwal.");
                        }
                    })
                    .catch(error => {
                        console.error("Terjadi kesalahan:", error);
                        alert("Terjadi kesalahan saat menghapus jadwal.");
                    });
            }
        }

        function openEditModal() {
            if (!selectedJadwal) return alert("Tidak ada jadwal untuk diedit.");
            document.getElementById("modalFormJudul").innerText = "Edit Jadwal";
            document.getElementById("jadwal_id").value = selectedJadwal.id;
            document.getElementById("nama_jadwal").value = selectedJadwal.nama_jadwal;
            document.getElementById("tanggal_mulai").value = selectedJadwal.tanggal_mulai;
            document.getElementById("tanggal_berakhir").value = selectedJadwal.tanggal_berakhir;
            document.getElementById("deskripsi").value = selectedJadwal.deskripsi;
            document.getElementById("tambahJadwalModal").style.display = "block";
            closeModal();
        }

        function confirmHapus() {
            if (!selectedJadwal) return alert("Tidak ada jadwal untuk dihapus.");
            if (confirm(`Yakin ingin menghapus jadwal "${selectedJadwal.nama_jadwal}"?`)) {
                fetch(`/hapusJadwal/${selectedJadwal.id}`, {
                        method: 'POST'
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            alert("Jadwal berhasil dihapus!");
                            closeModal();
                            renderCalendar(currentDate);
                        } else {
                            alert("Gagal menghapus jadwal.");
                        }
                    });
            }
        }

        function prevMonth() {
            currentDate.setMonth(currentDate.getMonth() - 1);
            renderCalendar(currentDate);
        }

        function nextMonth() {
            currentDate.setMonth(currentDate.getMonth() + 1);
            renderCalendar(currentDate);
        }

        renderCalendar(currentDate);
    </script>
</div>
<?= $this->endSection() ?>