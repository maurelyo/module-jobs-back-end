<?php

namespace App\Modules\Importacao\Http\Services;

use App\Core\Exceptions\BusinessException;
use App\Modules\Importacao\Domain\ImportacaoClienteRepository;
use App\Modules\Importacao\Domain\ImportacaoEntity;
use App\Modules\Importacao\Domain\ImportacaoRepository;
use App\Modules\Importacao\Jobs\ExcluirImportacao;
use App\Modules\Importacao\Validate\ImportacaoValidate;
use DateTime;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Class ImportacaoService
 * @package App\Modules\Importacao\Http\Services
 */
class ImportacaoService
{
    const RANGE_CHUNK = 5;

    /**
     * @var ImportacaoRepository
     */
    private $importacaoRepository;
    /**
     * @var ImportacaoClienteRepository
     */
    private $importacaoClienteRepository;
    /**
     * @var ImportacaoValidate
     */
    private $importacaoValidate;

    /**
     * ImportacaoService constructor.
     * @param ImportacaoRepository $importacaoRepository
     * @param ImportacaoValidate $importacaoValidate
     * @param ImportacaoClienteRepository $importacaoClienteRepository
     */
    public function __construct(
        ImportacaoRepository $importacaoRepository,
        ImportacaoValidate $importacaoValidate,
        ImportacaoClienteRepository $importacaoClienteRepository
    )
    {
        $this->importacaoRepository = $importacaoRepository;
        $this->importacaoValidate = $importacaoValidate;
        $this->importacaoClienteRepository = $importacaoClienteRepository;
    }

    /**
     * @return mixed
     */
    public function listar()
    {
        return $this->importacaoRepository->all();
    }

    /**
     * @param array $arrParams
     * @return ImportacaoEntity
     * @throws Exception
     */
    public function cadastrar(array $arrParams = array()): ImportacaoEntity
    {
        $this->importacaoValidate->validar($arrParams);
        $objImportacao = new ImportacaoEntity();
        $this->popular($objImportacao, $arrParams);
        $objImportacao->dt_cadastro = new DateTime;
        $objImportacao->save();
        return $objImportacao;
    }

    /**
     * @param ImportacaoEntity $objImportacao
     * @param array $arrParams
     * @throws Exception
     */
    private function popular(ImportacaoEntity $objImportacao, array $arrParams): void
    {
        $objImportacao->no_importacao = $arrParams['no_importacao'];
        $objImportacao->ds_cabecalho = $arrParams['ds_cabecalho'];
        $objImportacao->in_permite_idoso = $arrParams['in_permite_idoso'];
        $objImportacao->in_importar_telefone = $arrParams['in_importar_telefone'];
        $objImportacao->in_importar_email = $arrParams['in_importar_email'];
        $objImportacao->in_importar_endereco = $arrParams['in_importar_endereco'];
        $objImportacao->qt_sucesso = isset($arrParams['qt_sucesso']) ? $arrParams['qt_sucesso'] : null;
        $objImportacao->qt_falha = isset($arrParams['qt_falha']) ? $arrParams['qt_falha'] : null;
        $objImportacao->id_usuario = Auth::user()->getAuthIdentifier();
    }

    /**
     * @param $id
     * @param array $arrParams
     * @return mixed
     * @throws Exception
     */
    public function alterar($id, array $arrParams = array()): ImportacaoEntity
    {
        $this->importacaoValidate->validar($arrParams);
        $objImportacao = $this->recuperar($id);
        $this->popular($objImportacao, $arrParams);
        $objImportacao->save();
        return $objImportacao;
    }

    /**
     * @param $id
     * @param array $arrParams
     * @return ImportacaoEntity
     * @throws Exception
     */
    public function alterarPatch($id, array $arrParams = array()): ImportacaoEntity
    {
        $objImportacao = ImportacaoEntity::find($id);//$this->recuperar($id);

        if (isset($arrParams['qt_sucesso'])) {
            $this->importacaoValidate->validarQuantidadeSucesso($arrParams);
            $objImportacao->qt_sucesso = $arrParams['qt_sucesso'];
        }

        if (isset($arrParams['qt_falha'])) {
            $this->importacaoValidate->validarQuantidadeFalha($arrParams);
            $objImportacao->qt_falha = $arrParams['qt_falha'];
        }

        $objImportacao->dt_alteracao = new DateTime;
        $objImportacao->save();

        return $objImportacao;
    }

    /**
     * @param $id
     * @return ImportacaoEntity
     */
    public function recuperar($id): ImportacaoEntity
    {
        $this->importacaoValidate->validarUuid($id);
        $objImportacao = $this->importacaoRepository->find($id);
        if (!$objImportacao) {
            throw new BusinessException(BusinessException::INVALID_ID, 'Importação', 404);
        }
        return $objImportacao;
    }

    /**
     * @param $id
     * @return mixed
     * @throws Exception
     */
    public function excluir($id)
    {
        $objImportacao = $this->recuperar($id);
        $this->importacaoRepository->delete($id);

        // Dispara o JOB para excluir os clientes em background
        ExcluirImportacao::dispatch($objImportacao);
        return $objImportacao;
    }

    /**
     * Exclui fiscamente os clientes que não possuírem atendimentos
     * @param ImportacaoEntity $objImportacao
     */
    public function excluirImportacaoCliente(ImportacaoEntity $objImportacao)
    {
        DB::beginTransaction();
        try {
            $arrClienteSemAtendimento = $this->importacaoClienteRepository->listarCliente($objImportacao)->get();

            $sucesso = 0;
            $chunk = 0;

            Log::info('Início da exclusao fisica de ' . count($arrClienteSemAtendimento) . ' registros.');
            foreach ($arrClienteSemAtendimento as $objCliente) {
                $chunk++;
                $this->importacaoClienteRepository->excluirClienteFisicamente($objCliente->id_cliente);
                $sucesso++;
                if ($chunk === self::RANGE_CHUNK) {
                    $chunk = 0;
                    DB::commit();
                }
            }
            DB::commit();
            Log::info("Fim da exclusao: {$sucesso} registros com sucesso.");
        } catch (Exception $exception) {
            DB::rollBack();
            Log::error("Falha excluir importacao {$objImportacao->id_importacao}: " . $exception->getMessage());
        }
    }
}
