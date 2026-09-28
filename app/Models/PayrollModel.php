<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PayrollModel extends Model
{
    use HasFactory;

    protected $table = 'payrolls';
    protected $primaryKey = 'id';

    protected $fillable = [
        'employee_id', 'bulan', 'tahun', 'gaji_pokok', 
        'total_tunjangan', 'total_potongan', 'take_home_pay', 'status_pembayaran',
        'bpjs_kes_karyawan', 'bpjs_kes_perusahaan', 'bpjs_jht_karyawan', 'bpjs_jht_perusahaan',
        'bpjs_jp_karyawan', 'bpjs_jp_perusahaan', 'bpjs_jkk_perusahaan', 'bpjs_jkm_perusahaan',
        'pph21', 'tax_allowance', 'tax_method', 'ptkp_status', 'potongan_absen', 'lembur_pay', 'bonus_tambahan'
    ];
}

