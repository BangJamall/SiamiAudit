<?php

namespace App\Controllers;

use App\Models\checklistModel;
use App\Models\detailcModel;
use App\Models\loginModel;
use App\Models\temuanModel;
use App\Models\jadwalModel;
use App\Models\notifikasiModel;
use CodeIgniter\I18n\Time;

class Pages extends BaseController
{

    public function dashboard()
    {
        $loginModel = new loginModel();
        $checklistmodel = new checklistModel();
        $detailcmodel = new detailcModel();
        $temuanmodel = new temuanModel();
        $jadwalmodel = new jadwalModel();
        $notifikasi = new notifikasiModel();

        $username = session()->get('username');
        $user = $loginModel->find($username);
        $checklist = $checklistmodel->findAll();
        $detail = $detailcmodel->findAll();
        // Hapus jadwal yang sudah lewat
        $jadwalmodel->where('tanggal_berakhir <', date('Y-m-d'))->delete();


        foreach ($checklist as &$c) {
            $count = 0;
            foreach ($detail as $d) {
                if ($d['standar_id'] == $c['id']) {
                    $count++;
                }
            }
            $c['jumlah_item'] = $count;
        }

        $data = [
            'title' => 'SIAMI | Dashboard',
            'user'  => $user,
            'checklist' => $checklist,
            'temuan' => $temuanmodel->findAll(),
            'detail' => $detail,
            'jadwal' => $jadwalmodel->orderBy('tanggal_mulai', 'ASC')->findAll(),
            'notifikasi' => $notifikasi->orderBy('waktu', 'DESC')->findAll(),

        ];

        return view('pages/dashboard', $data);
    }

    public function checklist()
    {
        $model = new checklistModel;
        $model1 = new detailcModel;
        $loginModel = new loginModel();

        $username = session()->get('username');

        $user = $loginModel->find($username);
        $data = [
            'title' => 'SIAMI | Checklist Audit',
            'standarList' => $model->findAll(),
            'itemList' => $model1->findAll(),
            'user' => $user
        ];
        return view('pages/checklistaudit', $data);
    }
    public function jadwal()
    {
        $loginModel = new loginModel();
        $jadwalModal = new jadwalModel();

        $username = session()->get('username');
        $user = $loginModel->find($username);

        $data = [
            'title' => 'SIAMI | Jadwal Audit',
            'user' => $user,
            'jadwalModal' => $jadwalModal->findAll()
        ];
        return view('pages/jadwalaudit', $data);
    }
    public function temuan()
    {

        $this->hapusTemuanKadaluarsa();
        $model = new TemuanModel;
        $loginModel = new loginModel;
        $notifikasi = new notifikasiModel();

        $username = session()->get('username');
        // Ambil data user berdasarkan username
        $user = $loginModel->find($username);

        $data = [
            'title' => 'SIAMI | Temuan Audit',
            'temuan' => $model->findAll(),
            'user' => $user

        ];
        return view('pages/temuanaudit', $data);
    }
    public function notifikasi()
    {
        $loginModel = new loginModel;

        $username = session()->get('username');
        // Ambil data user berdasarkan username
        $user = $loginModel->find($username);
        $data = [
            'title' => 'SIAMI | Notifikasi',
            'user' => $user
        ];
        return view('pages/notifikasi', $data);
    }

    public function hapusTemuanKadaluarsa()
    {
        $model = new temuanModel();

        $today = date('Y-m-d');

        // Hapus semua temuan yang tanggal selesai-nya lewat dari hari ini
        $model->where('tanggal_selesai <', $today)->delete();
    }
}
