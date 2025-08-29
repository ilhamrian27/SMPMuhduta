<?php
// app/Models/VisiMisiModel.php
namespace App\Models;

use CodeIgniter\Model;

class VisiMisiModel extends Model
{
    protected $table      = 'visi_misi';
    protected $primaryKey = 'id';

    protected $useTimestamps = true;
    protected $allowedFields = ['visi', 'misi'];
}
