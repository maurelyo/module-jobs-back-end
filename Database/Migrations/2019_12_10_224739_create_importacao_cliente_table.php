<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateImportacaoClienteTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tb_importacao_cliente', function (Blueprint $table) {
            $table->uuid('id_importacao_cliente');
            $table->primary('id_importacao_cliente');
            $table->uuid('id_importacao');
            $table->foreign('id_importacao')->references('id_importacao')->on('tb_importacao');
            $table->uuid('id_cliente');
            $table->foreign('id_cliente')->references('id_cliente')->on('tb_cliente');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tb_importacao_cliente');
    }
}
