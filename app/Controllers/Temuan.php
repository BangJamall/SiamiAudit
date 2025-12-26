<?php

namespace App\Controllers;
use App\Models\temuanModel;
use App\Models\notifikasiModel;
use CodeIgniter\I18n\Time;


class Temuan extends BaseController{

    protected $notifikasiModel;

    public function __construct(){
        $this->notifikasiModel = new notifikasiModel();
    }
public function createtemuan(){
    $model = new temuanModel; 
    $validation = \Config\Services::validation();

    $rules = [
        'temuan' => [
            'rules' => 'required|is_unique[temuan_audit.temuan]',
            'errors' => [
                'required' => 'Temuan wajib diisi.',
                'is_unique' => 'Temuan sudah ada.',
            ]
        ]
    ];

    if (!$this->validate($rules)) {
        return redirect()->back()->withInput()->with('errors', $validation->getErrors());
    }
    

    $data = [
        'temuan' => $this->request->getVar('temuan'),
        'deskripsi' => $this->request->getVar('deskripsi'),
        'tanggal_temuan' => $this->request->getVar('tanggal_temuan'),
        'tanggal_selesai' => $this->request->getVar('tgl_selesai'),
    ];

    if ($model->insert($data)) {
        // Jika berhasil, baru kirim notifikasi
        $pesan = "Temuan '{$data['temuan']}' berhasil ditambahkan.";
        $this->notifikasiModel->insert([
            'pesan' => $pesan,
            'waktu' => Time::now(),
            'status' => 0,
        ]);

        return redirect()->back()->with('success', 'Temuan berhasil ditambahkan.');
    } else {
        return redirect()->back()->with('errors', ['Gagal menyimpan ke database.']);
    }
}

    public function deletetemuan($id){
        $model = new temuanModel;
        $itemData = $model->find($id);

        if(!$itemData){
            session()->setFlashdata('error', 'Item tidak ditemukan');
            return redirect()->to('pages/temuanaudit');
        }
        
        $model->delete($id);
            $pesan = "'{$itemData['temuan']}' berhasil dihapus.";

            // Insert notifikasi
            $this->notifikasiModel->insert([
                'pesan' => $pesan,
                'waktu' => Time::now(),
                'status' => 0,
            ]);
        session()->setFlashdata('success', 'Temuan Berhasil dihapus');



        return redirect()->to('pages/temuanaudit');
    }

public function edittemuan(){
    $model = new temuanModel; 
    $validation = \Config\Services::validation();
    $id = $this->request->getVar('id');

    $rules = [
        'temuan' => [
            'rules' => "required|is_unique[temuan_audit.temuan,id,{$id}]",
            'errors' => [
                'required' => 'Temuan Wajib diisi.',
                'is_unique' => 'Temuan sudah terdaftar.'
            ]
        ]
    ];

    if (!$this->validate($rules)) {
        return redirect()->back()->withInput()->with('errors', $validation->getErrors());
    }

    $data = [
        'temuan' => $this->request->getVar('temuan'),
        'deskripsi' => $this->request->getVar('deskripsi'),
        'tanggal_temuan' => $this->request->getVar('tanggal_temuan'),
        'tanggal_selesai' => $this->request->getVar('tgl_selesai'),
    ];

    if ($model->update($id, $data)) {
        // Insert notifikasi edit
        $pesan = "Temuan '{$data['temuan']}' berhasil diperbarui.";
        $this->notifikasiModel->insert([
            'pesan' => $pesan,
            'waktu' => Time::now(),
            'status' => 0,
        ]);

        return redirect()->back()->with('success', 'Temuan berhasil diperbarui.');
    } else {
        return redirect()->back()->with('errors', ['Gagal memperbarui.']);
    }
}
}