<?php

namespace App\Models;

use CodeIgniter\Model;

class checklistModel extends Model
{
    protected $table = 'checklist_audit';
    protected $primaryKey = 'id';
    protected $useTimestamps = false;
    protected $allowedFields = ['standar'];
}