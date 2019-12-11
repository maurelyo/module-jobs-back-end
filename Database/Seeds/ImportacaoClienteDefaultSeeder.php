<?php


namespace App\Modules\Importacao\Database\Seeds;

use App\Modules\Cliente\Domain\ClienteEntity;
use App\Modules\Importacao\Domain\ImportacaoEntity;
use DateTime;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Webpatser\Uuid\Uuid;

class ImportacaoClienteDefaultSeeder extends Seeder
{
    /**
     * @throws \Exception
     */
    public function run()
    {
        $importacao = ImportacaoEntity::create([
            'id_importacao' => Uuid::generate()->string,
            'no_importacao' => 'Rio Grande do Sul',
            'ds_cabecalho' => 'co_cpf;no_cliente;dt_nascimento;IDADE;Regime Juridico;ds_email;nu_ddd;nu_telefone;;Nome_Orgao; Valor ;Banco;MARGEM',
            'in_permite_idoso' => true,
            'in_importar_telefone' => true,
            'in_importar_email' => true,
            'in_importar_endereco' => true,
            'qt_sucesso' => 5253,
            'qt_falha' => 14540,
            'dt_alteracao' => new DateTime,
            'id_usuario' => 2,
        ]);

        $collectionCliente = ClienteEntity::all();
        foreach ($collectionCliente as $cliente) {
            DB::table('tb_importacao_cliente')->insert([
                'id_importacao_cliente' => Uuid::generate()->string,
                'id_importacao' => $importacao->id_importacao,
                'id_cliente' => $cliente->id_cliente,
            ]);
        }
    }
}
