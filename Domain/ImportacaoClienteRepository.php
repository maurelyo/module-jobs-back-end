<?php


namespace App\Modules\Importacao\Domain;


use App\Core\Domain\AbstractRepository;
use App\Modules\Apolo\Domain\CarteiraClienteEntity;
use App\Modules\Cliente\Domain\ClienteEntity;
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
     * @param ImportacaoEntity $objImportacao
     * @param bool $booClienteComAtendimento
     * @return Builder
     */
    public function listarCliente(ImportacaoEntity $objImportacao, $booClienteComAtendimento = false): Builder
    {
        $mixRetorno = DB::table('tb_importacao_cliente as ic')->select([
            'ic.id_cliente',
        ])
            ->leftJoin('tb_atendimento as a', 'a.id_cliente', '=', 'ic.id_cliente')
            ->where('ic.id_importacao', $objImportacao->id_importacao);

        return $booClienteComAtendimento ?
            $mixRetorno->whereNotNull('a.id_atendimento') :
            $mixRetorno->whereNull('a.id_atendimento');
    }

    public function excluirClienteFisicamente($strIdCliente)
    {
        $this->excluirClienteTelefone($strIdCliente)
            ->excluirClienteEmail($strIdCliente)
            ->excluirClienteEndereco($strIdCliente)
            ->excluirClienteCarteira($strIdCliente)
            ->excluirClienteImportacao($strIdCliente)
            ->excluirCliente($strIdCliente);
    }

    /**
     * @param $strIdCliente
     * @return $this
     */
    private function excluirCliente($strIdCliente)
    {
        ClienteEntity::where('id_cliente', $strIdCliente)->delete();
        return $this;
    }

    /**
     * @param $strIdCliente
     * @return $this
     */
    private function excluirClienteImportacao($strIdCliente)
    {
        ImportacaoClienteEntity::where('id_cliente', $strIdCliente)->delete();
        return $this;
    }

    /**
     * @param $strIdCliente
     * @return $this
     */
    private function excluirClienteCarteira($strIdCliente)
    {
        CarteiraClienteEntity::where('id_cliente', $strIdCliente)->delete();
        return $this;
    }

    /**
     * @param $strIdCliente
     * @return $this
     */
    private function excluirClienteTelefone($strIdCliente)
    {
        $queryBuilder = DB::table('tb_cliente_telefone as ct')
            ->where('ct.id_cliente', $strIdCliente);
        $arrWhere = [];
        foreach ($queryBuilder->get() as $objResult) {
            $arrWhere[] = $objResult->id_telefone;
        }
        $queryBuilder->delete();

        if ($arrWhere) {
            DB::table('tb_telefone as t')
                ->join('tb_cliente_telefone as ct', 't.id_telefone', '=', 'ct.id_telefone')
                ->where('ct.id_telefone', $arrWhere)
                ->delete();
        }
        return $this;
    }

    /**
     * @param $strIdCliente
     * @return $this
     */
    private function excluirClienteEmail($strIdCliente)
    {
        $queryBuilder = DB::table('tb_cliente_email as ce')
            ->where('ce.id_cliente', $strIdCliente);
        $arrWhere = [];
        foreach ($queryBuilder->get() as $objResult) {
            $arrWhere[] = $objResult->id_email;
        }
        $queryBuilder->delete();

        if ($arrWhere) {
            DB::table('tb_email as e')
                ->join('tb_cliente_email as ce', 'e.id_email', '=', 'ce.id_email')
                ->where('ce.id_email', $arrWhere)
                ->delete();
        }
        return $this;
    }

    /**
     * @param $strIdCliente
     * @return $this
     */
    private function excluirClienteEndereco($strIdCliente)
    {
        $queryBuilder = DB::table('tb_cliente_endereco as ce')
            ->where('ce.id_cliente', $strIdCliente);
        $arrWhere = [];
        foreach ($queryBuilder->get() as $objResult) {
            $arrWhere[] = $objResult->id_endereco;
        }
        $queryBuilder->delete();

        if ($arrWhere) {
            DB::table('tb_endereco as e')
                ->join('tb_cliente_endereco as ce', 'e.id_endereco', '=', 'ce.id_endereco')
                ->where('ce.id_endereco', $arrWhere)
                ->delete();
        }
        return $this;
    }
}
