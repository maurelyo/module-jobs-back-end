<?php


namespace App\Modules\Endereco\Database\Seeds;

use App\Core\Domain\RoleEntity;
use DateTime;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ModulePermissionSeeder extends Seeder
{
    public function run()
    {
        $array = [
            '\App\Modules\Endereco\Http\Controllers\IndexController@index',
            '\App\Modules\Endereco\Http\Controllers\IndexController@store',
            '\App\Modules\Endereco\Http\Controllers\IndexController@show',
            '\App\Modules\Endereco\Http\Controllers\IndexController@update',
            '\App\Modules\Endereco\Http\Controllers\IndexController@destroy',
            '\App\Modules\Endereco\Http\Controllers\TipoEnderecoController@index',
            '\App\Modules\Endereco\Http\Controllers\UnidadeFederativaController@index',
        ];
        foreach ($array as $strName) {
            DB::table('permissions')->insert([
                'name' => $strName,
                'guard_name' => RoleEntity::GUARD_NAME,
                'created_at' => new DateTime,
                'updated_at' => new DateTime,
            ]);
        }
    }
}
