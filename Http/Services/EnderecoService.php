<?php

namespace App\Modules\Endereco\Http\Services;

use App\Core\Exceptions\BusinessException;
use App\Modules\Endereco\Domain\EnderecoEntity;
use App\Modules\Endereco\Domain\EnderecoRepository;
use App\Modules\Endereco\Domain\TipoEnderecoEntity;
use App\Modules\Endereco\Domain\UnidadeFederativaEntity;
use App\Modules\Endereco\Validate\EnderecoValidate;
use DateTime;
use Exception;
use Illuminate\Support\Facades\Auth;

/**
 * Class EnderecoService
 * @package App\Modules\Endereco\Http\Services
 */
class EnderecoService
{
    /**
     * @var EnderecoRepository
     */
    private $enderecoRepository;
    /**
     * @var EnderecoValidate
     */
    private $enderecoValidate;

    /**
     * EnderecoService constructor.
     * @param EnderecoRepository $enderecoRepository
     * @param EnderecoValidate $enderecoValidate
     */
    public function __construct(
        EnderecoRepository $enderecoRepository,
        EnderecoValidate $enderecoValidate
    ) {
        $this->enderecoRepository = $enderecoRepository;
        $this->enderecoValidate = $enderecoValidate;
    }

    /**
     * @return mixed
     */
    public function listar()
    {
        return $this->enderecoRepository->all();
    }

    /**
     * @param array $arrParams
     * @return EnderecoEntity
     * @throws Exception
     */
    public function cadastrar(array $arrParams = array())
    {
        $this->enderecoValidate->validar($arrParams);
        $objEndereco = new EnderecoEntity();
        $this->popular($objEndereco, $arrParams);
        $objEndereco->save();
        return $objEndereco;
    }

    /**
     * @param $id
     * @param array $arrParams
     * @return mixed
     * @throws Exception
     */
    public function alterar($id, array $arrParams = array())
    {
        $this->enderecoValidate->validar($arrParams);
        $objEndereco = $this->recuperar($id);
        $this->popular($objEndereco, $arrParams);
        $objEndereco->save();
        return $objEndereco;
    }

    /**
     * @param $id
     * @return mixed
     * @throws Exception
     */
    public function excluir($id)
    {
        $objEndereco = $this->recuperar($id);
        $this->enderecoRepository->delete($id);
        return $objEndereco;
    }

    /**
     * @param $id
     * @return EnderecoEntity
     */
    public function recuperar($id): EnderecoEntity
    {
        $this->enderecoValidate->validarUuid($id);
        $objEndereco = $this->enderecoRepository->find($id);
        if (!$objEndereco) {
            throw new BusinessException(BusinessException::INVALID_ID, 'Endereço', 404);
        }
        return $objEndereco;
    }

    /**
     * @param EnderecoEntity $objEndereco
     * @param array $arrParams
     * @throws Exception
     */
    private function popular(EnderecoEntity $objEndereco, array $arrParams)
    {
        if (!isset($arrParams['id_tipo_endereco']) || empty($arrParams['id_tipo_endereco'])) {
            $arrParams['id_tipo_endereco'] = TipoEnderecoEntity::ID_TIPO_ENDERECO_RESIDENCIAL;
        }
        if (!isset($arrParams['id_unidade_federativa']) || empty($arrParams['id_unidade_federativa'])) {
            $arrParams['id_unidade_federativa'] = UnidadeFederativaEntity::ID_UNIDADE_FEDERATIVA_DF;
        }
        $objEndereco->id_tipo_endereco = (int)$arrParams['id_tipo_endereco'];
        $objEndereco->id_unidade_federativa = (int)$arrParams['id_unidade_federativa'];
        $objEndereco->co_cep = isset($arrParams['co_cep']) ? $arrParams['co_cep'] : null;
        $objEndereco->ds_logradouro         = $arrParams['ds_logradouro'];
        $objEndereco->co_numero             = $arrParams['co_numero'];
        $objEndereco->no_cidade             = $arrParams['no_cidade'];
        $objEndereco->no_bairro             = $arrParams['no_bairro'];
        $objEndereco->ds_referencia = isset($arrParams['ds_referencia']) ? $arrParams['ds_referencia'] : null;
        $objEndereco->dt_alteracao          = new DateTime;
        $objEndereco->id_usuario            = Auth::user()->getAuthIdentifier();
    }
}
