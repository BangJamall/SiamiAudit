<?php

namespace App\Controllers;

use App\Models\checklistModel;
use App\Models\detailcModel;
use App\Models\notifikasiModel;
use CodeIgniter\I18n\Time;

class Checklist extends BaseController
{
    protected $notifikasiModel;

    public function __construct()
    {
        $this->notifikasiModel = new notifikasiModel();
    }

    public function createstandar()
    {
        $validation = \Config\Services::validation();

        $rules = [
            'standar' => [
                'rules' => 'required|is_unique[checklist_audit.standar]',
                'errors' => [
                    'required' => 'Standar harus diisi',
                    'is_unique' => 'Standar sudah terdaftar.'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $model = new checklistModel();
        $data = [
            'standar' => $this->request->getVar('standar'),
        ];

        if (!$model->insert($data)) {
            return redirect()->back()->with('errors', ['Gagal menyimpan ke database.']);
        }

        // Buat pesan setelah berhasil insert
        $pesan = "Standar '{$data['standar']}' berhasil ditambahkan.";

        // Tambahkan notifikasi
        $this->notifikasiModel->insert([
            'pesan' => $pesan,
            'waktu' => Time::now(),
            'status' => 0,
        ]);

        return redirect()->back()->with('pesan', 'Standar berhasil ditambahkan.');
    }

    public function deletestandar($id)
    {
        $model = new checklistModel();

        // Ambil data standar berdasarkan id sebelum dihapus
        $standarData = $model->find($id);

        if (!$standarData) {
            // Jika data tidak ditemukan, bisa kasih flashdata error
            session()->setFlashdata('error', 'Data standar tidak ditemukan.');
            return redirect()->to('pages/checklistaudit');
        }

        $model->delete($id);
        $pesan = "'{$standarData['standar']}' berhasil dihapus.";

        $this->notifikasiModel->insert([
            'pesan' => $pesan,
            'waktu' => Time::now(),
            'status' => 0,
        ]);

        session()->setFlashdata('pesan', 'Standar berhasil dihapus');

        return redirect()->to('pages/checklistaudit');
    }


    public function createitem()
    {
        $validation = \Config\Services::validation();

        $rules = [
            'bukti_file' => [
                'rules' => 'permit_empty|valid_url|regex_match[/^https:\/\/drive\.google\.com\/.+$/]',
                'errors' => [
                    'valid_url' => 'Harus berupa URL yang valid',
                    'regex_match' => 'Harus berupa link Google Drive',
                ]
            ],

            'item' => [
                'rules' => 'required|is_unique[detail_checklist.item]',
                'errors' => [
                    'is_unique' => 'Item sudah ada.',
                    'required' => 'Item Wajib diisi.',
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $itemModel = new detailcModel();

        // Simpan data ke database
        $saveResult = $itemModel->save([
            'standar_id' => $this->request->getPost('standar_id'),
            'item'       => $this->request->getPost('item'),
            'skor'       => $this->request->getPost('skor') ?? null,
            'catatan'    => $this->request->getPost('catatan'),
            'bukti_file' => $this->request->getPost('bukti_file'),
        ]);

        if ($saveResult) {
            // Insert notifikasi
            $pesan = "Item '" . $this->request->getPost('item') . "berhasil ditambahkan.";

            // Pastikan kamu punya properti notifikasiModel di controller
            $this->notifikasiModel->insert([
                'pesan' => $pesan,
                'waktu' => Time::now(),
                'status' => 0,
            ]);
        }
        return redirect()->to('pages/checklistaudit')->with('pesan', 'Item berhasil ditambahkan');
    }


    public function deleteitem($id)
    {
        $model = new detailcModel;
        $itemData = $model->find($id);
        $model->delete($id);

        $pesan = "Item {$itemData['item']} berhasil dihapus.";
        // Insert notifikasi
        $this->notifikasiModel->insert([
            'pesan' => $pesan,
            'waktu' => Time::now(),
            'status' => 0,
        ]);
        session()->setFlashdata('pesan', 'Item Berhasil dihapus');

        return redirect()->to('pages/checklistaudit');
    }

    public function editItem($id)
    {
        $itemModel = new detailcModel();

        $file = $this->request->getFile('bukti_file');
        $fileName = null;

        if (!empty($file) && !preg_match('#^https?://#i', $file)) {
            $file = 'https://' . $file;
        }
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $fileName = $file->getRandomName();
            $file->move('uploads', $fileName);
        }

        // Siapkan data
        $data = [
            'standar_id' => $this->request->getPost('standar_id'),
            'item'       => $this->request->getPost('item'),
            'skor'       => $this->request->getPost('skor') ?? null,
            'catatan'    => $this->request->getPost('catatan'),
            'bukti_file' => $this->request->getPost('bukti_file'),
        ];

        $itemModel->update($id, $data);
        $pesan = "Item {$data['item']} telah diperbarui.";
        $this->notifikasiModel->insert([
            'pesan' => $pesan,
            'waktu' => Time::now(),
            'status' => 0
        ]);

        return redirect()->back()->with('pesan', 'Item berhasil diperbarui');
    }
}
