<?php


namespace App\Modules\Importacao\Domain;


use App\Core\Domain\AbstractRepository;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

/**
 * Class ImportacaoClienteRepository
 * @package App\Modules\Importacao\Domain
 */
class ImportacaoClienteRepository extends AbstractRepository
{
    /**
     * UserRepository constructor.
     */
    public function __construct()
    {
        parent::__construct(new ImportacaoClienteEntity);
    }

    /**
     * @param $strIdCliente
     * @return Builder
     */
    public function listar(string $strIdCliente): Builder
    {
        return DB::table('tb_cliente_endereco as ce')->select([
            'e.id_endereco',
            'te.id_tipo_endereco',
            'te.no_tipo_endereco',
            'uf.id_unidade_federativa',
            'uf.no_unidade_federativa',
            'uf.sg_unidade_federativa',
            'e.co_cep',
            'e.ds_logradouro',
            'e.co_numero',
            'e.no_cidade',
            'e.no_bairro',
            'e.ds_referencia',
            'e.dt_alteracao',
            'e.id_usuario',
        ])
            ->join('tb_cliente as c', 'c.id_cliente', '=', 'ce.id_cliente')
            ->join('tb_endereco as e', 'e.id_endereco', '=', 'ce.id_endereco')
            ->join('tb_tipo_endereco as te', 'e.id_tipo_endereco', '=', 'te.id_tipo_endereco')
            ->join('tb_unidade_federativa as uf', 'e.id_unidade_federativa', '=', 'uf.id_unidade_federativa')
            ->where('ce.id_cliente', $strIdCliente)
            ->whereNull(['e.dt_exclusao']);
    }
}
