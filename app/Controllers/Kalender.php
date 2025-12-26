<?php

namespace App\Controllers;

use App\Models\jadwalModel;
use App\Models\notifikasiModel;
use CodeIgniter\I18n\Time;

class Kalender extends BaseController
{
    protected $jadwalModel;
    protected $notifikasiModel;

    public function __construct()
    {
        $this->jadwalModel = new jadwalModel();
        $this->notifikasiModel = new notifikasiModel();
        // Atur timezone sesuai kebutuhan, contoh Jakarta:
        date_default_timezone_set('Asia/Makassar');
    }

    public function tambahJadwal()
    {
        $data = [
            'nama_jadwal'      => $this->request->getPost('nama_jadwal'),
            'tanggal_mulai'    => $this->request->getPost('tanggal_mulai'),
            'tanggal_berakhir' => $this->request->getPost('tanggal_berakhir'),
            'deskripsi'        => $this->request->getPost('deskripsi'),
        ];

        if ($this->jadwalModel->insert($data)) {
            // Notifikasi tanpa waktu di pesan
            $pesan = "Jadwal '{$data['nama_jadwal']}' berhasil ditambahkan";

            $this->notifikasiModel->insert([
                'pesan' => $pesan,
                'waktu' => Time::now(),
                'status' => 0,
            ]);


            return $this->response->setJSON(['success' => true]);
        } else {
            return $this->response->setJSON(['success' => false]);
        }
    }

    public function getJadwal($tanggal = null)
    {
        $this->jadwalModel->where('tanggal_berakhir <', date('Y-m-d'))->delete();
        $data = $this->jadwalModel
            ->where('tanggal_mulai <=', $tanggal)
            ->where('tanggal_berakhir >=', $tanggal)
            ->findAll();

        return $this->response->setJSON($data);
    }

    public function hapusJadwal($id)
    {
        $jadwal = $this->jadwalModel->find($id);

        if ($jadwal && $this->jadwalModel->delete($id)) {
            $pesan = "Jadwal '{$jadwal['nama_jadwal']}' berhasil dihapus";

            $this->notifikasiModel->insert([
                'pesan' => $pesan,
                'waktu' => Time::now(),
                'status' => 0,
            ]);

            return $this->response->setJSON(['success' => true]);
        } else {
            return $this->response->setJSON(['success' => false]);
        }
    }

    public function editJadwal($id)
    {
        $data = [
            'nama_jadwal'      => $this->request->getPost('nama_jadwal'),
            'tanggal_mulai'    => $this->request->getPost('tanggal_mulai'),
            'tanggal_berakhir' => $this->request->getPost('tanggal_berakhir'),
            'deskripsi'        => $this->request->getPost('deskripsi'),
        ];

        if ($this->jadwalModel->update($id, $data)) {
            $pesan = "Jadwal '{$data['nama_jadwal']}' berhasil diedit";

            $this->notifikasiModel->insert([
                'pesan' => $pesan,
                'waktu' => Time::now(),
                'status' => 0,
            ]);

            return $this->response->setJSON(['success' => true]);
        } else {
            return $this->response->setJSON(['success' => false]);
        }
    }

    public function getTanggalJadwal()
    {
        $result = $this->jadwalModel->select('tanggal_mulai, tanggal_berakhir')->findAll();

        $tanggalJadwal = [];

        foreach ($result as $row) {
            $start = strtotime($row['tanggal_mulai']);
            $end = strtotime($row['tanggal_berakhir']);

            for ($i = $start; $i <= $end; $i += 86400) { // tambah per hari
                $tanggalJadwal[] = date('Y-m-d', $i);
            }
        }

        // hapus duplikat biar efisien
        $tanggalJadwal = array_values(array_unique($tanggalJadwal));

        return $this->response->setJSON($tanggalJadwal);
    }
}
