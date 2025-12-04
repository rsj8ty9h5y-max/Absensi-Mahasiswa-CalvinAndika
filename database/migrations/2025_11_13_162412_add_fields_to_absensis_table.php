<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldsToAbsensisTable extends Migration
{
    public function up()
    {
        Schema::table('absensis', function (Blueprint $table) {
            // tambahkan kolom hanya jika belum ada
            if (! Schema::hasColumn('absensis', 'pertemuan_id')) {
                $table->integer('pertemuan_id')->nullable()->after('id');
            }

            if (! Schema::hasColumn('absensis', 'nim')) {
                $table->string('nim')->nullable()->after('pertemuan_id');
            }

            if (! Schema::hasColumn('absensis', 'waktu')) {
                $table->dateTime('waktu')->nullable()->after('nim');
            }

            // contoh tambahan lainnya (sesuaikan dengan yang ada di migrasimu)
            if (! Schema::hasColumn('absensis', 'keterangan')) {
                $table->text('keterangan')->nullable()->after('status');
            }
        });
    }

    public function down()
    {
        Schema::table('absensis', function (Blueprint $table) {
            // untuk sqlite, penghapusan kolom bisa bermasalah — hati-hati.
            if (Schema::hasColumn('absensis', 'waktu')) {
                $table->dropColumn('waktu');
            }
            if (Schema::hasColumn('absensis', 'nim')) {
                $table->dropColumn('nim');
            }
            if (Schema::hasColumn('absensis', 'pertemuan_id')) {
                $table->dropColumn('pertemuan_id');
            }
            if (Schema::hasColumn('absensis', 'keterangan')) {
                $table->dropColumn('keterangan');
            }
        });
    }
}