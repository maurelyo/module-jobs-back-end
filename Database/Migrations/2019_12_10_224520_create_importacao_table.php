<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateImportacaoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tb_importacao', function (Blueprint $table) {
            $table->uuid('id_importacao');
            $table->primary('id_importacao');
            $table->string('no_importacao', 200);
            $table->text('ds_cabecalho');
            $table->boolean('in_permite_idoso')->default(false);
            $table->boolean('in_importar_telefone')->default(true);
            $table->boolean('in_importar_email')->default(true);
            $table->boolean('in_importar_endereco')->default(true);
            $table->integer('qt_sucesso')->nullable();
            $table->integer('qt_falha')->nullable();
            $table->timestamp('dt_exclusao')->nullable();
            $table->timestamp('dt_alteracao')->useCurrent();
            $table->integer('id_usuario')->useCurrent();
            $table->foreign('id_usuario')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tb_importacao');
    }
}
