<?php

namespace App\Modules\Importacao\Jobs;

use App\Modules\Importacao\Domain\ImportacaoEntity;
use App\Modules\Importacao\Http\Services\ImportacaoService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

/**
 * Class ExcluirImportacao
 * @package App\Modules\Importacao\Jobs
 */
class ExcluirImportacao implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * @var ImportacaoEntity
     */
    protected $objImportacao;

    /**
     * The number of seconds the job can run before timing out.
     *
     * @var int
     */
    public $timeout = 600;

    /**
     * ExcluirImportacao constructor.
     * @param ImportacaoEntity $objImportacao
     */
    public function __construct(ImportacaoEntity $objImportacao)
    {
        $this->objImportacao = $objImportacao;
        $this->connection = 'database';
    }

    /**
     * Este Job é disparado quando uma Importação
     * é excluída para que seja removido todos os
     * clientes e seus dados relacionados
     *
     * @param ImportacaoService $importacaoService
     */
    public function handle(ImportacaoService $importacaoService)
    {
        Log::info(
            'Iniciando exclusao de clientes da importacao ID: ' . $this->objImportacao->id_importacao .
            ', Título: ' . $this->objImportacao->no_importacao
        );
        $importacaoService->excluirImportacaoCliente($this->objImportacao);
        Log::info('Fim da exclusao');
    }
}
