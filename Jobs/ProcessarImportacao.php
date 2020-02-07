<?php

namespace App\Modules\Importacao\Jobs;

use App\Modules\Atlas\Domain\AnexoEntity;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Artisan;

/**
 * Class ProcessarImportacao
 * @package App\Modules\Importacao\Jobs
 */
class ProcessarImportacao implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * @var AnexoEntity
     */
    protected $objAnexo;

    /**
     * ProcessarImportacao constructor.
     * @param AnexoEntity $objAnexo
     */
    public function __construct(AnexoEntity $objAnexo)
    {
        $this->objAnexo = $objAnexo;
        $this->connection = 'database';
    }

    /**
     * Este Job é disparado quando um Anexo do tipo
     * Recurso 'importacao-cliente' é cadastrado
     */
    public function handle()
    {
        // Ambos os parametros são obrigatórios
        Artisan::call('import:csv', [
            'id_importacao' => $this->objAnexo->id_referencia,
            'no_hash_anexo' => $this->objAnexo->no_hash,
        ]);
    }
}
