<?php

namespace App\Modules\Endereco\Domain;

use Illuminate\Database\Eloquent\Model;

/**
 * Class TipoEnderecoEntity
 * @package App\Modules\Endereco\Domain
 */
class TipoEnderecoEntity extends Model
{
    const ID_TIPO_ENDERECO_RESIDENCIAL = 1;

    /**
     * @var string
     */
    protected $table = 'tb_tipo_endereco';

    /**
     * @var string
     */
    protected $primaryKey = 'id_tipo_endereco';

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id_tipo_endereco',
        'no_tipo_endereco',
    ];
}
