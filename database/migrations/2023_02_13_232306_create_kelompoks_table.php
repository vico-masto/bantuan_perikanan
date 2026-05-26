<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateKelompoksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('kelompoks', function (Blueprint $table) {
            $table->id();
            $table->string('kelompok', 100);
            // $table->string('struktur', 100);
            $table->string('ketua', 100);
            $table->string('sekertaris', 100);
            $table->string('bendahara', 100);
            $table->string('anggota', 100);
            $table->string('ttl_ketua', 50);
            $table->string('alamat', 100);
            $table->string('hp_kel', 12);
            $table->string('kusuka', 100);
            $table->string('kapal', 100);
            $table->string('proposal', 255);
            $table->enum('status', ['y', 'n'])->nullable()->default('n');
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
        Schema::dropIfExists('kelompoks');
    }
}
