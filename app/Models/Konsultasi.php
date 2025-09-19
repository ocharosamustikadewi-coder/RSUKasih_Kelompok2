<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Konsultasi extends Model
{
    use HasFactory;

    protected $fillable = [
        'tanggal_kunjungan',
        'poli',
        'nama_dokter',
        'waktu_temu',
        'jenis_pembayaran',
    ];
}
?>