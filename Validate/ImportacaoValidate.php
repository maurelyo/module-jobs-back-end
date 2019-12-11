<?php


namespace App\Modules\Importacao\Validate;


use App\Core\Exceptions\BusinessException;
use App\Core\Validate\AbstractValidate;
use Illuminate\Support\Facades\Validator;

/**
 * Class ImportacaoValidate
 * @package App\Modules\Importacao\Validate
 */
class ImportacaoValidate extends AbstractValidate
{
    /**
     * @param array $arrParams
     * @throws BusinessException
     */
    public function validar(array $arrParams = array()): void
    {
        $this->validarNomeImportacao($arrParams);
        $this->validarCabecalho($arrParams);
        $this->validarPermiteIdoso($arrParams);
        $this->validarImportarTelefone($arrParams);
        $this->validarImportarEmail($arrParams);
        $this->validarImportarEndereco($arrParams);
    }

    /**
     * @param $arrParams
     * @throws BusinessException
     */
    private function validarNomeImportacao($arrParams): void
    {
        if (Validator::make($arrParams, ['no_importacao' => 'required|string|max:200'])->fails()) {
            throw new BusinessException(BusinessException::INVALID_PARAM, 'Título');
        }
    }

    /**
     * @param $arrParams
     * @throws BusinessException
     */
    private function validarCabecalho($arrParams): void
    {
        if (Validator::make($arrParams, ['ds_cabecalho' => 'required|string'])->fails()) {
            throw new BusinessException(BusinessException::INVALID_PARAM, 'Cabeçalho');
        }
    }

    /**
     * @param $arrParams
     * @throws BusinessException
     */
    private function validarPermiteIdoso($arrParams): void
    {
        if (Validator::make($arrParams, ['in_permite_idoso' => 'required|boolean'])->fails()) {
            throw new BusinessException(BusinessException::INVALID_PARAM, 'Idoso');
        }
    }

    /**
     * @param $arrParams
     * @throws BusinessException
     */
    private function validarImportarTelefone($arrParams): void
    {
        if (Validator::make($arrParams, ['in_importar_telefone' => 'required|boolean'])->fails()) {
            throw new BusinessException(BusinessException::INVALID_PARAM, 'Importar Telefone');
        }
    }

    /**
     * @param $arrParams
     * @throws BusinessException
     */
    private function validarImportarEmail($arrParams): void
    {
        if (Validator::make($arrParams, ['in_importar_email' => 'required|boolean'])->fails()) {
            throw new BusinessException(BusinessException::INVALID_PARAM, 'Importar E-mail');
        }
    }

    /**
     * @param $arrParams
     * @throws BusinessException
     */
    private function validarImportarEndereco($arrParams): void
    {
        if (Validator::make($arrParams, ['in_importar_endereco' => 'required|boolean'])->fails()) {
            throw new BusinessException(BusinessException::INVALID_PARAM, 'Importar Endereço');
        }
    }

    /**
     * @param $arrParams
     * @throws BusinessException
     */
    protected function validarQuantidadeSucesso($arrParams): void
    {
        if (Validator::make($arrParams,
            ['qt_sucesso' => 'nullable|integer'])->fails()
        ) {
            throw new BusinessException(BusinessException::INVALID_PARAM, 'Quantidade com Sucesso');
        }
    }

    /**
     * @param $arrParams
     * @throws BusinessException
     */
    protected function validarQuantidadeFalha($arrParams): void
    {
        if (Validator::make($arrParams,
            ['qt_falha' => 'nullable|integer'])->fails()
        ) {
            throw new BusinessException(BusinessException::INVALID_PARAM, 'Quantidade com Falha');
        }
    }
}
