<?php
namespace App\Models;

use CodeIgniter\Model;

class jadwalModel extends Model
{
    protected $table = 'jadwal_audit';
    protected $primaryKey = 'id';
   protected $allowedFields = ['nama_jadwal', 'tanggal_mulai', 'tanggal_berakhir', 'deskripsi'];
}
?>