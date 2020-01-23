<?php

namespace App\Modules\Importacao\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ImportacaoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id_importacao' => $this->id_importacao,
            'no_importacao' => $this->no_importacao,
            'ds_cabecalho' => $this->ds_cabecalho,
            'in_permite_idoso' => $this->in_permite_idoso,
            'in_importar_telefone' => $this->in_importar_telefone,
            'in_importar_email' => $this->in_importar_email,
            'in_importar_endereco' => $this->in_importar_endereco,
            'qt_sucesso' => $this->qt_sucesso,
            'qt_falha' => $this->qt_falha,
            'dt_cadastro' => $this->dt_cadastro,
            'dt_alteracao'          => $this->dt_alteracao,
            'id_usuario'            => $this->id_usuario,
        ];
    }
}
