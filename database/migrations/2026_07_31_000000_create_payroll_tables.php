<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Users
        if (!Schema::hasTable('users')) {
            Schema::create('users', function (Blueprint $table) {
                $table->id();
                $table->string('username')->unique();
                $table->string('email')->nullable();
                $table->string('password');
                $table->string('role')->default('staff');
                $table->string('full_name')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        // 2. Clients
        if (!Schema::hasTable('clients')) {
            Schema::create('clients', function (Blueprint $table) {
                $table->id();
                $table->string('no_klien')->nullable();
                $table->string('nama');
                $table->string('email')->nullable();
                $table->string('telepon')->nullable();
                $table->string('sektor')->nullable();
                $table->string('nib')->nullable();
                $table->string('npwp')->nullable();
                $table->date('tgl_gabung')->nullable();
                $table->text('alamat')->nullable();
                $table->string('status')->default('Aktif');
                $table->decimal('bpjs_kes_percent', 5, 2)->default(4.00);
                $table->decimal('bpjs_jht_percent', 5, 2)->default(3.70);
                $table->decimal('overtime_rate_per_hour', 15, 2)->default(0);
                $table->string('tax_method')->default('GROSS');
                $table->integer('cut_off_start')->default(21);
                $table->integer('cut_off_end')->default(20);
                $table->timestamps();
            });
        }

        // 3. Divisions
        if (!Schema::hasTable('divisions')) {
            Schema::create('divisions', function (Blueprint $table) {
                $table->id();
                $table->string('nama');
                $table->unsignedBigInteger('client_id')->nullable();
                $table->timestamps();
            });
        }

        // 4. Departments
        if (!Schema::hasTable('departments')) {
            Schema::create('departments', function (Blueprint $table) {
                $table->id();
                $table->string('nama');
                $table->unsignedBigInteger('division_id')->nullable();
                $table->unsignedBigInteger('client_id')->nullable();
                $table->timestamps();
            });
        }

        // 5. Positions
        if (!Schema::hasTable('positions')) {
            Schema::create('positions', function (Blueprint $table) {
                $table->id();
                $table->string('nama');
                $table->string('level')->nullable();
                $table->string('employee_name')->nullable();
                $table->string('email')->nullable();
                $table->string('phone')->nullable();
                $table->unsignedBigInteger('department_id')->nullable();
                $table->integer('hari_kerja')->default(22);
                $table->timestamps();
            });
        }

        // 6. Global Divisions, Departments, Positions
        if (!Schema::hasTable('global_divisions')) {
            Schema::create('global_divisions', function (Blueprint $table) {
                $table->id();
                $table->string('nama');
                $table->string('kode')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('global_departments')) {
            Schema::create('global_departments', function (Blueprint $table) {
                $table->id();
                $table->string('nama');
                $table->string('kode')->nullable();
                $table->unsignedBigInteger('global_division_id')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('global_positions')) {
            Schema::create('global_positions', function (Blueprint $table) {
                $table->id();
                $table->string('nama');
                $table->string('kode')->nullable();
                $table->unsignedBigInteger('global_department_id')->nullable();
                $table->timestamps();
            });
        }

        // 7. Work Locations
        if (!Schema::hasTable('work_locations')) {
            Schema::create('work_locations', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('client_id')->default(1);
                $table->string('lokasi_kerja');
                $table->string('location_code')->nullable();
                $table->unsignedBigInteger('division_id')->nullable();
                $table->unsignedBigInteger('department_id')->nullable();
                $table->unsignedBigInteger('position_id')->nullable();
                $table->string('provinsi')->nullable();
                $table->string('kota_kabupaten')->nullable();
                $table->timestamps();
            });
        }

        // 8. FPK Master
        if (!Schema::hasTable('fpk_master')) {
            Schema::create('fpk_master', function (Blueprint $table) {
                $table->id();
                $table->string('nomor_fpk')->unique();
                $table->string('nama_fpk');
                $table->string('provinsi')->nullable();
                $table->string('city')->nullable();
                $table->string('status')->default('active');
                $table->timestamps();
            });
        }

        // 9. Minimum Wages
        if (!Schema::hasTable('minimum_wages')) {
            Schema::create('minimum_wages', function (Blueprint $table) {
                $table->id();
                $table->string('nama_daerah');
                $table->string('tipe')->default('UMK');
                $table->decimal('nominal', 15, 2)->default(0);
                $table->integer('tahun')->default(2026);
                $table->timestamps();
            });
        }

        // 10. Employees
        if (!Schema::hasTable('employees')) {
            Schema::create('employees', function (Blueprint $table) {
                $table->id();
                $table->string('nik')->unique();
                $table->string('employ_id')->nullable();
                $table->string('nama');
                $table->string('email')->nullable();
                $table->string('no_rekening')->nullable();
                $table->string('bank_name')->nullable();
                $table->string('ptkp')->default('TK/0');
                $table->decimal('gaji_pokok', 15, 2)->default(0);
                $table->unsignedBigInteger('position_id')->nullable();
                $table->unsignedBigInteger('division_id')->nullable();
                $table->unsignedBigInteger('department_id')->nullable();
                $table->unsignedBigInteger('client_id')->default(1);
                $table->unsignedBigInteger('work_location_id')->nullable();
                $table->unsignedBigInteger('minimum_wage_id')->nullable();
                $table->unsignedBigInteger('fpk_id')->nullable();
                $table->date('tgl_masuk')->nullable();
                $table->date('start_contract')->nullable();
                $table->date('end_contract')->nullable();
                $table->string('tipe_perjanjian')->default('PKWT');
                $table->string('status')->default('Aktif');
                $table->string('status_pernikahan')->default('Lajang');
                $table->integer('jumlah_anak')->default(0);
                $table->text('alamat')->nullable();
                $table->string('tempat_lahir')->nullable();
                $table->date('tanggal_lahir')->nullable();
                $table->string('npwp')->nullable();
                $table->integer('hari_kerja')->default(22);
                $table->decimal('denda_absen', 15, 2)->default(0);
                $table->integer('custom_standard_days')->nullable();
                $table->timestamps();
            });
        }

        // 11. Contracts
        if (!Schema::hasTable('contracts')) {
            Schema::create('contracts', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('employee_id');
                $table->unsignedBigInteger('client_id')->default(1);
                $table->string('no_kontrak');
                $table->date('tgl_mulai')->nullable();
                $table->date('tgl_berakhir')->nullable();
                $table->decimal('gaji_pokok', 15, 2)->default(0);
                $table->string('status_pkwt')->default('Aktif');
                $table->timestamps();
            });
        }

        // 12. Contract Compensations
        if (!Schema::hasTable('contract_compensations')) {
            Schema::create('contract_compensations', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('employee_id');
                $table->unsignedBigInteger('contract_id')->nullable();
                $table->unsignedBigInteger('client_id')->default(1);
                $table->decimal('basic_salary', 15, 2)->default(0);
                $table->integer('masa_kerja_tahun')->default(0);
                $table->integer('masa_kerja_bulan')->default(0);
                $table->integer('masa_kerja_hari')->default(0);
                $table->decimal('multiplier', 8, 4)->default(0);
                $table->decimal('nilai_kompensasi', 15, 2)->default(0);
                $table->decimal('nilai_kompensasi_final', 15, 2)->default(0);
                $table->string('status')->default('Pending');
                $table->string('ditetapkan_oleh')->nullable();
                $table->timestamp('ditetapkan_pada')->nullable();
                $table->string('disetujui_oleh')->nullable();
                $table->timestamp('disetujui_pada')->nullable();
                $table->text('catatan')->nullable();
                $table->date('tgl_mulai_kerja')->nullable();
                $table->date('tgl_akhir_kontrak')->nullable();
                $table->timestamps();
            });
        }

        // 13. Payroll Scheme Templates
        if (!Schema::hasTable('payroll_scheme_templates')) {
            Schema::create('payroll_scheme_templates', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('client_id')->default(1);
                $table->unsignedBigInteger('division_id')->nullable();
                $table->unsignedBigInteger('department_id')->nullable();
                $table->unsignedBigInteger('position_id')->nullable();
                $table->string('nama_skema');
                $table->text('deskripsi')->nullable();
                $table->string('sumber_gaji')->default('nominal');
                $table->decimal('nilai_gaji_pokok', 15, 2)->default(0);
                $table->unsignedBigInteger('minimum_wage_id')->nullable();
                $table->decimal('tunjangan_transport', 15, 2)->default(0);
                $table->decimal('tunjangan_makan', 15, 2)->default(0);
                $table->decimal('tunjangan_komunikasi', 15, 2)->default(0);
                $table->decimal('tunjangan_jabatan', 15, 2)->default(0);
                $table->decimal('tunjangan_kehadiran', 15, 2)->default(0);
                $table->decimal('tunjangan_kinerja', 15, 2)->default(0);
                $table->decimal('potongan_pinjaman', 15, 2)->default(0);
                $table->decimal('potongan_kasbon', 15, 2)->default(0);
                $table->decimal('potongan_lainnya', 15, 2)->default(0);
                $table->decimal('potongan_per_alpa', 15, 2)->default(0);
                $table->decimal('bonus_per_hadir', 15, 2)->default(0);
                $table->decimal('rate_lembur_per_jam', 15, 2)->default(0);
                $table->decimal('bpjs_kes_karyawan', 5, 2)->default(1.0);
                $table->decimal('bpjs_kes_perusahaan', 5, 2)->default(4.0);
                $table->decimal('bpjs_jht_karyawan', 5, 2)->default(2.0);
                $table->decimal('bpjs_jht_perusahaan', 5, 2)->default(3.7);
                $table->decimal('bpjs_jp_karyawan', 5, 2)->default(1.0);
                $table->decimal('bpjs_jp_perusahaan', 5, 2)->default(2.0);
                $table->decimal('bpjs_jkk_perusahaan', 5, 2)->default(0.24);
                $table->decimal('bpjs_jkm_perusahaan', 5, 2)->default(0.30);
                $table->string('metode_pajak')->default('GROSS');
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        // 14. Payroll Periods
        if (!Schema::hasTable('payroll_periods')) {
            Schema::create('payroll_periods', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('client_id')->default(1);
                $table->integer('bulan');
                $table->integer('tahun');
                $table->string('status_cutoff')->default('Open');
                $table->date('pay_date')->nullable();
                $table->timestamps();
            });
        }

        // 15. Payroll Period Checks
        if (!Schema::hasTable('payroll_period_checks')) {
            Schema::create('payroll_period_checks', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('period_id');
                $table->unsignedBigInteger('employee_id')->nullable();
                $table->string('issue_type');
                $table->text('issue_detail')->nullable();
                $table->boolean('is_resolved')->default(false);
                $table->timestamps();
            });
        }

        // 16. Payrolls
        if (!Schema::hasTable('payrolls')) {
            Schema::create('payrolls', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('employee_id');
                $table->integer('bulan');
                $table->integer('tahun');
                $table->decimal('gaji_pokok', 15, 2)->default(0);
                $table->decimal('total_tunjangan', 15, 2)->default(0);
                $table->decimal('total_potongan', 15, 2)->default(0);
                $table->decimal('take_home_pay', 15, 2)->default(0);
                $table->string('status_pembayaran')->default('Pending');
                $table->decimal('bpjs_kes_karyawan', 15, 2)->default(0);
                $table->decimal('bpjs_kes_perusahaan', 15, 2)->default(0);
                $table->decimal('bpjs_jht_karyawan', 15, 2)->default(0);
                $table->decimal('bpjs_jht_perusahaan', 15, 2)->default(0);
                $table->decimal('bpjs_jp_karyawan', 15, 2)->default(0);
                $table->decimal('bpjs_jp_perusahaan', 15, 2)->default(0);
                $table->decimal('bpjs_jkk_perusahaan', 15, 2)->default(0);
                $table->decimal('bpjs_jkm_perusahaan', 15, 2)->default(0);
                $table->decimal('pph21', 15, 2)->default(0);
                $table->decimal('tax_allowance', 15, 2)->default(0);
                $table->string('tax_method')->default('GROSS');
                $table->string('ptkp_status')->default('TK/0');
                $table->decimal('potongan_absen', 15, 2)->default(0);
                $table->decimal('lembur_pay', 15, 2)->default(0);
                $table->decimal('bonus_tambahan', 15, 2)->default(0);
                $table->timestamps();
            });
        }

        // 17. Payroll Details
        if (!Schema::hasTable('payroll_details')) {
            Schema::create('payroll_details', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('payroll_id');
                $table->string('nama_komponen');
                $table->string('tipe');
                $table->decimal('jumlah', 15, 2)->default(0);
                $table->timestamps();
            });
        }

        // 18. Attendances
        if (!Schema::hasTable('attendances')) {
            Schema::create('attendances', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('employee_id');
                $table->date('tanggal');
                $table->string('status')->default('Hadir');
                $table->decimal('jam_lembur', 8, 2)->default(0);
                $table->timestamps();
            });
        }

        // 19. System Logs
        if (!Schema::hasTable('system_logs')) {
            Schema::create('system_logs', function (Blueprint $table) {
                $table->id();
                $table->text('description')->nullable();
                $table->unsignedBigInteger('client_id')->nullable();
                $table->string('action')->nullable();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->string('user_name')->nullable();
                $table->timestamp('created_at')->useCurrent();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('payroll_details');
        Schema::dropIfExists('payrolls');
        Schema::dropIfExists('payroll_period_checks');
        Schema::dropIfExists('payroll_periods');
        Schema::dropIfExists('payroll_scheme_templates');
        Schema::dropIfExists('contract_compensations');
        Schema::dropIfExists('contracts');
        Schema::dropIfExists('employees');
        Schema::dropIfExists('minimum_wages');
        Schema::dropIfExists('fpk_master');
        Schema::dropIfExists('work_locations');
        Schema::dropIfExists('positions');
        Schema::dropIfExists('departments');
        Schema::dropIfExists('divisions');
        Schema::dropIfExists('clients');
        Schema::dropIfExists('users');
    }
};
