<?php

namespace App\Controllers;

use App\Models\notifikasiModel;
use CodeIgniter\I18n\Time;

class notifikasi extends BaseController
{
    protected $notifikasiModel;

    public function __construct()
    {
        $this->notifikasiModel = new notifikasiModel();
    }

    // Ambil semua notifikasi, urut dari terbaru
    public function getNotifikasi()
    {
        $notifikasi = $this->notifikasiModel
            ->orderBy('waktu', 'DESC')
            ->findAll();

        return $this->response->setJSON($notifikasi);
    }

    // Tandai notifikasi sebagai sudah dibaca
    public function bacaNotifikasi($id)
    {
        if ($this->notifikasiModel->find($id)) {
            $this->notifikasiModel->update($id, ['status' => 1]);
            return $this->response->setJSON(['success' => true]);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Notifikasi tidak ditemukan']);
        }
    }

    // Hapus notifikasi yang lebih dari 5 hari
    public function hapusNotifikasiLama()
    {
        $limithari = Time::now()->subDays(4)->toDateTimeString();

        $this->notifikasiModel
            ->where('waktu <', $limithari)
            ->delete();

        return $this->response->setJSON(['success' => true, 'message' => 'Notifikasi lama dihapus']);
    }
}
