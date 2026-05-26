<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBiodatasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('biodatas', function (Blueprint $table) {
            $table->id();
            $table->string('nik', 100);
            $table->string('nama', 100);
            $table->string('tempat_lahir', 100);
            $table->date('tanggal_lahir');
            $table->string('alamat', 255);
            $table->string('kecamatan', 100);
            $table->string('desa', 100);
            $table->string('hp', 12);
            $table->string('kusuka', 20);
            $table->enum('jenis', ['Perorangn', 'Kelompok']);
            $table->enum('status', ['Y', 'N'])->nullable()->default('N');
            $table->string('jabatan', 100)->nullable();
            $table->string('foto', 255)->nullable()->default('foto');
            $table->string('role_bio', 50)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('biodatas');
    }
}
