<?php

namespace App\Models;

use CodeIgniter\Model;

class detailcModel extends Model
{
    protected $table = 'detail_checklist';
    protected $primaryKey = 'id';
    protected $useTimestamps = false;
    protected $allowedFields = ['standar_id','item', 'skor', 'catatan', 'bukti_file'];
}