<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDataPerorangansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('data_perorangans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('idBiodata');
            $table->foreign('idBiodata')->references('id')->on('biodatas')->onDelete('cascade');
            $table->unsignedBigInteger('paket');
            $table->foreign('paket')->references('id')->on('programs')->onDelete('cascade');
            $table->string('noBast', 100);
            $table->date('tgl_bast');
            $table->string('dokBast', 255);
            $table->string('noNphd', 100);
            $table->date('tgl_nphd');
            $table->string('dokNphd', 255);
            $table->text('dokumentasi');
            $table->text('proposal');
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
        Schema::dropIfExists('data_perorangans');
    }
}
