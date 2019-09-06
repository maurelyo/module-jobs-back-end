<?php

namespace App\Modules\Endereco\Http\Controllers;

use App\Core\Http\Controllers\Controller;
use App\Modules\Endereco\Http\Resources\EnderecoResource;
use App\Modules\Endereco\Http\Resources\EnderecoResourceCollection;
use App\Modules\Endereco\Http\Services\EnderecoService;
use Exception;
use Illuminate\Http\Request;

class IndexController extends Controller
{
    /**
     * @var EnderecoService
     */
    private $enderecoService;

    /**
     * EnderecoController constructor.
     * @param EnderecoService $enderecoService
     */
    public function __construct(EnderecoService $enderecoService)
    {
        $this->enderecoService = $enderecoService;
    }

    /**
     * Lista Enderecos
     * @return EnderecoResourceCollection
     */
    public function index()
    {
        return new EnderecoResourceCollection($this->enderecoService->listar()->get());
    }

    /**
     * @param Request $request
     * @return EnderecoResource
     * @throws Exception
     */
    public function store(Request $request)
    {
        return new EnderecoResource($this->enderecoService->cadastrar($request->all()));
    }

    /**
     * @param $id
     * @param Request $request
     * @return EnderecoResource
     * @throws Exception
     */
    public function update($id, Request $request)
    {
        return new EnderecoResource($this->enderecoService->alterar($id, $request->all()));
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param $id
     * @return EnderecoResource
     * @throws Exception
     */
    public function destroy($id)
    {
        return new EnderecoResource($this->enderecoService->excluir($id));
    }

    /**
     * @param $id
     * @return EnderecoResource
     * @throws Exception
     */
    public function show($id)
    {
        return new EnderecoResource($this->enderecoService->recuperar($id));
    }
}
