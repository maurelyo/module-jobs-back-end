<?php

namespace App\Modules\Importacao\Console\Commands;

use App\Modules\Apolo\Http\Services\CarteiraService;
use App\Modules\Cliente\Domain\ClienteEntity;
use App\Modules\ClienteContato\Domain\ClienteEmailEntity;
use App\Modules\ClienteContato\Domain\ClienteTelefoneEntity;
use App\Modules\ClienteEndereco\Domain\ClienteEnderecoEntity;
use App\Modules\Contato\Domain\DdiEntity;
use App\Modules\Contato\Domain\EmailEntity;
use App\Modules\Contato\Domain\TelefoneEntity;
use App\Modules\Contato\Domain\TipoEmailEntity;
use App\Modules\Contato\Domain\TipoTelefoneEntity;
use App\Modules\Endereco\Domain\EnderecoEntity;
use App\Modules\Endereco\Domain\TipoEnderecoEntity;
use App\Modules\Importacao\Domain\ImportacaoClienteEntity;
use App\Modules\Importacao\Domain\ImportacaoEntity;
use App\Modules\Importacao\Http\Services\ImportacaoService;
use DateInterval;
use DateTime;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Webpatser\Uuid\Uuid;


/**
 * Class ImportCSV
 *
 * @package App\Modules\Importacao\Console\Commands
 */
class ImportCSV extends Command
{
    const ID_USUARIO = 2;
    const RANGE_CHUNK_INSERT = 5;
    const ID_CONFIG_ATLAS = 'dbc53bcb-ab57-4db8-b7b3-46955a7ff2f4';
    const IDADE_IDOSO = 65;

    // Definição das colunas de dados pessoais
    const NO_COL_CPF = 'co_cpf';
    const NO_COL_NOME = 'no_cliente';
    const NO_COL_NASCIMENTO = 'dt_nascimento';

    // Dados de contato
    const NO_COL_DDD = 'nu_ddd';
    const NO_COL_TELEFONE = 'nu_telefone';
    const NO_COL_EMAIL = 'ds_email';

    // Endereço
    const NO_COL_LOGRADOURO = 'ds_logradouro';
    const NO_COL_UF = 'sg_unidade_federativa';
    const NO_COL_NU_ENDERECO = 'co_numero';
    const NO_COL_REFERENCIA_ENDERECO = 'ds_referencia';
    const NO_COL_CIDADE = 'no_cidade';
    const NO_COL_BAIRRO = 'no_bairro';

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'import:csv {id_importacao} {no_hash_anexo}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Le arquivo em formato CSV e cadastra na base de Clientes';

    /**
     * Lista de UF para cadastro de endereço
     *
     * @var array
     */
    private $arrUf = [
        'AC' => 1,
        'AL' => 2,
        'AP' => 3,
        'AM' => 4,
        'BA' => 5,
        'CE' => 6,
        'DF' => 7,
        'ES' => 8,
        'GO' => 9,
        'MA' => 10,
        'MT' => 11,
        'MS' => 12,
        'MG' => 13,
        'PA' => 14,
        'PB' => 15,
        'PR' => 16,
        'PE' => 17,
        'PI' => 18,
        'RJ' => 19,
        'RN' => 20,
        'RS' => 21,
        'RO' => 22,
        'RR' => 23,
        'SC' => 24,
        'SP' => 25,
        'SE' => 26,
        'TO' => 27,
    ];

    /**
     * @var ImportacaoService
     */
    private $importacaoService;

    /**
     * @var ImportacaoEntity
     */
    private $objImportacao;

    /**
     * @var CarteiraService
     */
    private $carteiraService;

    /**
     * Create a new command instance.
     *
     * ImportCSV constructor.
     * @param ImportacaoService $importacaoService
     * @param CarteiraService $carteiraService
     */
    public function __construct(ImportacaoService $importacaoService, CarteiraService $carteiraService)
    {
        parent::__construct();
        $this->importacaoService = $importacaoService;
        $this->carteiraService = $carteiraService;
    }

    /**
     * Execute the console command.
     *
     */
    public function handle()
    {
        try {
            $this->objImportacao = $this->importacaoService->recuperar($this->argument('id_importacao'));
            $strNoArquivo = $this->argument('no_hash_anexo');

            $filePath = storage_path('app') . '/' . $strNoArquivo;
            Log::info('Iniciando leitura do arquivo: ' . $filePath);
            $arrCarga = $this->csvToArray($filePath);

            Log::info('Carregamento do arquivo realizado: ' . count($arrCarga) . ' linhas.');
            $arrResult = $this->insert($arrCarga);

            DB::commit();
            // Atualiza a data de finalizacao da importação
            $this->importacaoService->alterarPatch($this->objImportacao->id_importacao, $arrResult);

            // Cadastra os novos clientes na carteira dos funcionarios
            $this->carteiraService->cadastrarEmMassa($this->objImportacao->id_importacao);
        } catch (Exception $exception) {
            Log::error('Falha ao importar CSV: ' . $exception->getMessage());
        }
    }

    /**
     * @param array $arrCarga
     * @return array
     */
    private function insert(array $arrCarga = [])
    {
        $sucesso = 0;
        $falha = 0;
        $skipped = 0;
        $chunk = 0;

        Log::info('Início da carga no banco de dados.');
        DB::beginTransaction();
        foreach ($arrCarga as $arrCliente) {
            $chunk++;
            try {
                if ((!isset($arrCliente[self::NO_COL_NOME]) || empty($arrCliente[self::NO_COL_NOME])) ||
                    (!isset($arrCliente[self::NO_COL_CPF]) || empty($arrCliente[self::NO_COL_CPF])) ||
                    !Validator::make(
                        ['co_cpf' => preg_replace("/\D+/", "", $arrCliente[self::NO_COL_CPF])],
                        ['co_cpf' => 'exists:tb_cliente,co_cpf']
                    )->fails() ||
                    !$this->permiteCadastrarPelaIdade($arrCliente)
                ) {
                    $skipped++;
                    continue;
                }

                $cliente = $this->cadastrarCliente($arrCliente);

                if ($this->objImportacao->in_importar_endereco) {
                    $this->cadastrarEndereco($cliente, $arrCliente);
                }

                if ($this->objImportacao->in_importar_telefone) {
                    $this->cadastrarTelefone($cliente, $arrCliente);
                }

                if ($this->objImportacao->in_importar_email) {
                    $this->cadastrarEmail($cliente, $arrCliente);
                }

                if ($chunk === self::RANGE_CHUNK_INSERT) {
                    $chunk = 0;
                    DB::commit();
                }
                $sucesso++;
            } catch (Exception $e) {
                DB::rollBack();
                Log::notice($e->getMessage());
                $falha++;
                continue;
            }
        }
        // Caso o numero de sucesso seja menor que o range nao fez o commit
        $sucesso = $sucesso < self::RANGE_CHUNK_INSERT ? 0 : $sucesso;

        Log::info('Fim da carga: ' .
            $sucesso . ' registros com sucesso, ' .
            $falha . ' registros com falha e ' .
            $skipped . ' registros sem os dados básicos.'
        );

        return [
            'qt_sucesso' => $sucesso,
            'qt_falha' => $falha,
        ];
    }

    /**
     * @param array $arrCliente
     * @return ClienteEntity
     * @throws Exception
     */
    private function cadastrarCliente(array $arrCliente = []): ClienteEntity
    {
        $arrParamsCliente = [];
        if (isset($arrCliente[self::NO_COL_NASCIMENTO]) && !empty($arrCliente[self::NO_COL_NASCIMENTO]) &&
            $dtNascimento = DateTime::createFromFormat('d/m/Y', $arrCliente[self::NO_COL_NASCIMENTO])
        ) {
            $arrParamsCliente[self::NO_COL_NASCIMENTO] = $dtNascimento;
        }

        $cliente = ClienteEntity::create(array_merge($arrParamsCliente, [
            'id_cliente' => Uuid::generate()->string,
            'no_cliente' => $arrCliente[self::NO_COL_NOME],
            'co_cpf' => preg_replace("/\D+/", "", $arrCliente[self::NO_COL_CPF]),
            'dt_alteracao' => new DateTime,
            'id_usuario' => self::ID_USUARIO,
        ]));

        ImportacaoClienteEntity::create([
            'id_importacao_cliente' => Uuid::generate()->string,
            'id_importacao' => $this->objImportacao->id_importacao,
            'id_cliente' => $cliente->id_cliente,
        ]);

        return $cliente;
    }

    /**
     * @param ClienteEntity $cliente
     * @param $arrCliente
     * @throws Exception
     */
    private function cadastrarEndereco(ClienteEntity $cliente, $arrCliente)
    {
        if (isset($arrCliente[self::NO_COL_LOGRADOURO]) && !empty($arrCliente[self::NO_COL_LOGRADOURO]) &&
            isset($arrCliente[self::NO_COL_NU_ENDERECO]) && !empty($arrCliente[self::NO_COL_NU_ENDERECO]) &&
            isset($arrCliente[self::NO_COL_CIDADE]) && !empty($arrCliente[self::NO_COL_CIDADE]) &&
            isset($arrCliente[self::NO_COL_BAIRRO]) && !empty($arrCliente[self::NO_COL_BAIRRO]) &&
            isset($arrCliente[self::NO_COL_UF]) && !empty($arrCliente[self::NO_COL_UF])
        ) {
            // Cadastra o endereço
            $endereco = EnderecoEntity::create([
                'id_endereco' => Uuid::generate()->string,
                'id_tipo_endereco' => TipoEnderecoEntity::ID_TIPO_ENDERECO_RESIDENCIAL,
                'id_unidade_federativa' => $this->arrUf[strtoupper($arrCliente[self::NO_COL_UF])],
                'ds_logradouro' => $arrCliente[self::NO_COL_LOGRADOURO],
                'co_numero' => $arrCliente[self::NO_COL_NU_ENDERECO],
                'no_cidade' => $arrCliente[self::NO_COL_CIDADE],
                'no_bairro' => $arrCliente[self::NO_COL_BAIRRO],
                'ds_referencia' => isset($arrCliente[self::NO_COL_REFERENCIA_ENDERECO]) ? $arrCliente[self::NO_COL_REFERENCIA_ENDERECO] : null,
                'dt_alteracao' => new DateTime,
                'id_usuario' => self::ID_USUARIO,
            ]);

            // Cria relacionamento entre endereço e cliente
            ClienteEnderecoEntity::create([
                'id_cliente_endereco' => Uuid::generate()->string,
                'id_cliente' => $cliente->id_cliente,
                'id_endereco' => $endereco->id_endereco,
            ]);
        }
    }

    /**
     * @param ClienteEntity $cliente
     * @param $arrCliente
     * @throws Exception
     */
    private function cadastrarTelefone(ClienteEntity $cliente, $arrCliente)
    {
        if (isset($arrCliente[self::NO_COL_TELEFONE]) && !empty($arrCliente[self::NO_COL_TELEFONE])) {
            // Trata DDD iniciado com 0
            $strDdd = '';
            if (isset($arrCliente[self::NO_COL_DDD]) && !empty($arrCliente[self::NO_COL_DDD])) {
                $strDdd = $arrCliente[self::NO_COL_DDD][0] == 0 ? substr($arrCliente[self::NO_COL_DDD], 1) : $arrCliente[self::NO_COL_DDD];
            }

            // Cadastra o telefone
            $telefone = TelefoneEntity::create([
                'id_telefone' => Uuid::generate()->string,
                'id_tipo_telefone' => TipoTelefoneEntity::ID_TIPO_TELEFONE_OUTROS,
                'id_ddi' => DdiEntity::ID_DDI_BRASIL,
                'nu_telefone' => $strDdd . $arrCliente[self::NO_COL_TELEFONE],
                'dt_alteracao' => new DateTime,
                'id_usuario' => self::ID_USUARIO,
            ]);

            // Cria relacionamento entre telefone e cliente
            ClienteTelefoneEntity::create([
                'id_cliente_telefone' => Uuid::generate()->string,
                'id_cliente' => $cliente->id_cliente,
                'id_telefone' => $telefone->id_telefone,
            ]);
        }
    }

    /**
     * @param ClienteEntity $cliente
     * @param $arrCliente
     * @throws \Exception
     */
    private function cadastrarEmail(ClienteEntity $cliente, $arrCliente)
    {
        if (isset($arrCliente[self::NO_COL_EMAIL]) && !empty($arrCliente[self::NO_COL_EMAIL])) {
            // Cadastra o email
            $email = EmailEntity::create([
                'id_email' => Uuid::generate()->string,
                'id_tipo_email' => TipoEmailEntity::ID_TIPO_EMAIL_PRINCIPAL,
                'ds_email' => trim(strtolower($arrCliente[self::NO_COL_EMAIL])),
                'dt_alteracao' => new DateTime,
                'id_usuario' => self::ID_USUARIO,
            ]);

            // Cria relacionamento entre email e cliente
            ClienteEmailEntity::create([
                'id_cliente_email' => Uuid::generate()->string,
                'id_cliente' => $cliente->id_cliente,
                'id_email' => $email->id_email
            ]);
        }
    }

    /**
     * @param array $arrCliente
     * @return bool
     * @throws Exception
     */
    private function permiteCadastrarPelaIdade($arrCliente = [])
    {
        // Verifica se a importacao deseja excluir idosos e
        // se o cliente possui data de nascimento informada
        if ($this->objImportacao->in_permite_idoso ||
            !isset($arrCliente[self::NO_COL_NASCIMENTO]) ||
            empty($arrCliente[self::NO_COL_NASCIMENTO])
        ) {
            return true;
        }

        // Verifica se a data de nascimento ultrapassa a data limite para IDOSO
        $dataNascimentoLimite = new DateTime;
        $dataNascimentoLimite->sub(new DateInterval('P' . self::IDADE_IDOSO . 'Y'));
        return DateTime::createFromFormat('d/m/Y', $arrCliente[self::NO_COL_NASCIMENTO]) &&
            DateTime::createFromFormat('d/m/Y', $arrCliente[self::NO_COL_NASCIMENTO]) > $dataNascimentoLimite;
    }

    /**
     * @param string $filename
     * @param string $delimiter
     * @return array|bool
     */
    private function csvToArray($filename = '', $delimiter = ';')
    {
        if (!file_exists($filename) || !is_readable($filename)) {
            return false;
        }

        $header = null;
        $data = array();
        if (($handle = fopen($filename, 'r')) !== false) {
            while (($row = fgetcsv($handle, 0, $delimiter)) !== false) {
                if (!$header) {
                    $rowFormatted = [];
                    foreach ($row as $titulo) {
                        if (substr($titulo, 0, 3) === '﻿') {
                            $titulo = substr($titulo, 3);
                        }
                        $rowFormatted[] = strtolower(trim($titulo));
                    }
                    $header = $rowFormatted;
                } else {
                    $data[] = array_combine($header, $row);
                }
            }
            fclose($handle);
        }

        return $data;
    }
}
