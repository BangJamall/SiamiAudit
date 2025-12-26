<?php

namespace App\Models;

use CodeIgniter\Model;

class temuanModel extends Model
{
    protected $table = 'temuan_audit';
    protected $primaryKey = 'id';
    protected $useTimestamps = false;
    protected $allowedFields = ['tanggal_temuan', 'tanggal_selesai', 'deskripsi', 'bukti_file', 'temuan'];
}