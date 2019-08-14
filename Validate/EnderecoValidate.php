<?php


namespace App\Modules\Endereco\Validate;


use App\Core\Exceptions\BusinessException;
use App\Core\Validate\AbstractValidate;
use Illuminate\Support\Facades\Validator;

/**
 * Class EnderecoValidate
 * @package App\Modules\Endereco\Validate
 */
class EnderecoValidate extends AbstractValidate
{
    /**
     * @param array $arrParams
     * @throws BusinessException
     */
    public function validar(array $arrParams = array()): void
    {
        $this->validarTipoEndereco($arrParams);
        $this->validarUnidadeFederativa($arrParams);
        $this->validarCep($arrParams);
        $this->validarLogradouro($arrParams);
        $this->validarNumero($arrParams);
        $this->validarCidade($arrParams);
        $this->validarBairro($arrParams);
        $this->validarReferencia($arrParams);
    }

    /**
     * @param $arrParams
     * @throws BusinessException
     */
    private function validarTipoEndereco($arrParams): void
    {
        if (Validator::make($arrParams,
            ['id_tipo_endereco' => 'nullable|integer|exists:tb_tipo_endereco'])->fails()
        ) {
            throw new BusinessException(BusinessException::INVALID_PARAM, 'Tipo de Endereço');
        }
    }

    /**
     * @param $arrParams
     * @throws BusinessException
     */
    private function validarUnidadeFederativa($arrParams): void
    {
        if (Validator::make($arrParams,
            ['id_unidade_federativa' => 'nullable|integer|exists:tb_unidade_federativa'])->fails()
        ) {
            throw new BusinessException(BusinessException::INVALID_PARAM, 'Unidade Federativa');
        }
    }

    /**
     * @param $arrParams
     * @throws BusinessException
     */
    private function validarCep($arrParams): void
    {
        if (Validator::make($arrParams, ['co_cep' => 'nullable|string|max:8'])->fails()) {
            throw new BusinessException(BusinessException::INVALID_PARAM, 'CEP');
        }
    }

    /**
     * @param $arrParams
     * @throws BusinessException
     */
    private function validarLogradouro($arrParams): void
    {
        if (Validator::make($arrParams, ['ds_logradouro' => 'required|string|max:200'])->fails()) {
            throw new BusinessException(BusinessException::INVALID_PARAM, 'Logradouro');
        }
    }

    /**
     * @param $arrParams
     * @throws BusinessException
     */
    private function validarNumero($arrParams): void
    {
        if (Validator::make($arrParams, ['co_numero' => 'required|string|max:10'])->fails()) {
            throw new BusinessException(BusinessException::INVALID_PARAM, 'Número Endereço');
        }
    }

    /**
     * @param $arrParams
     * @throws BusinessException
     */
    private function validarCidade($arrParams): void
    {
        if (Validator::make($arrParams, ['no_cidade' => 'required|string|max:80'])->fails()) {
            throw new BusinessException(BusinessException::INVALID_PARAM, 'Cidade');
        }
    }

    /**
     * @param $arrParams
     * @throws BusinessException
     */
    private function validarBairro($arrParams): void
    {
        if (Validator::make($arrParams, ['no_bairro' => 'required|string|max:80'])->fails()) {
            throw new BusinessException(BusinessException::INVALID_PARAM, 'Bairro');
        }
    }

    /**
     * @param $arrParams
     * @throws BusinessException
     */
    private function validarReferencia($arrParams): void
    {
        if (Validator::make($arrParams, ['ds_referencia' => 'nullable|string|max:100'])->fails()) {
            throw new BusinessException(BusinessException::INVALID_PARAM, 'Referência');
        }
    }
}
