<?php

namespace App\Modules\Importacao\Http\Controllers;

use App\Core\Http\Controllers\Controller;
use App\Modules\Importacao\Http\Resources\ImportacaoResource;
use App\Modules\Importacao\Http\Resources\ImportacaoResourceCollection;
use App\Modules\Importacao\Http\Services\ImportacaoService;
use Exception;
use Illuminate\Http\Request;

class IndexController extends Controller
{
    /**
     * @var ImportacaoService
     */
    private $importacaoService;

    /**
     * ImportacaoController constructor.
     * @param ImportacaoService $importacaoService
     */
    public function __construct(ImportacaoService $importacaoService)
    {
        $this->importacaoService = $importacaoService;
    }

    /**
     * Lista Importacaos
     * @return ImportacaoResourceCollection
     */
    public function index()
    {
        return new ImportacaoResourceCollection($this->importacaoService->listar()->get());
    }

    /**
     * @param Request $request
     * @return ImportacaoResource
     * @throws Exception
     */
    public function store(Request $request)
    {
        return new ImportacaoResource($this->importacaoService->cadastrar($request->all()));
    }

    /**
     * @param $id
     * @param Request $request
     * @return ImportacaoResource
     * @throws Exception
     */
    public function update($id, Request $request)
    {
        return new ImportacaoResource($this->importacaoService->alterar($id, $request->all()));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param $id
     * @return ImportacaoResource
     * @throws Exception
     */
    public function destroy($id)
    {
        return new ImportacaoResource($this->importacaoService->excluir($id));
    }

    /**
     * @param $id
     * @return ImportacaoResource
     * @throws Exception
     */
    public function show($id)
    {
        return new ImportacaoResource($this->importacaoService->recuperar($id));
    }
}
