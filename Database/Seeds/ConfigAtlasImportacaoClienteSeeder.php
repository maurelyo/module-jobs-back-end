<?php


namespace App\Modules\Importacao\Database\Seeds;

use DateTime;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ConfigAtlasImportacaoClienteSeeder extends Seeder
{
    public function run()
    {
        DB::table('tb_config')->insert([
            'id_config' => 'dbc53bcb-ab57-4db8-b7b3-46955a7ff2f4',
            'ds_recurso' => 'importacao-cliente',
            'tp_permitido' => 'xlsx',
            'nu_tamanho_limite' => 20480,
            'nu_quantidade_limite' => 1,
            'dt_alteracao' => new DateTime,
            'in_publico' => false,
        ]);
    }
}
