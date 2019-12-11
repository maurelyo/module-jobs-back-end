<?php


namespace App\Modules\Importacao\Domain;


use App\Core\Domain\AbstractRepository;
use Illuminate\Support\Facades\DB;

/**
 * Class ImportacaoRepository
 * @package App\Modules\Importacao\Domain
 */
class ImportacaoRepository extends AbstractRepository
{
    /**
     * UserRepository constructor.
     */
    public function __construct()
    {
        parent::__construct(new ImportacaoEntity());
    }

    /**
     * @return \Illuminate\Database\Query\Builder
     */
    public function listar()
    {
        return DB::table('tb_importacao as i')->select([
            'i.id_importacao',
            'i.no_importacao',
            'i.ds_cabecalho',
            'i.in_permite_idoso',
            'i.in_importar_telefone',
            'i.in_importar_email',
            'i.in_importar_endereco',
            'i.qt_sucesso',
            'i.qt_falha',
            'i.dt_alteracao',
            'i.id_usuario',
        ])->whereNull(['dt_exclusao']);
    }
}
