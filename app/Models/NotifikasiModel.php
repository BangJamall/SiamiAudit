<?php

namespace App\Models;

use CodeIgniter\Model;

class NotifikasiModel extends Model
{
    protected $table = 'notifikasi_audit';
    protected $primaryKey = 'id';
    protected $useTimestamps = false;
    protected $allowedFields = ['pesan', 'waktu', 'status', 'user_id'];
}
