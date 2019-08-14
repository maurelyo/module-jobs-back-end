<?php

namespace App\Modules\Endereco\Domain;

use Illuminate\Database\Eloquent\Model;

/**
 * Class UnidadeFederativaEntity
 * @package App\Modules\Endereco\Domain
 */
class UnidadeFederativaEntity extends Model
{
    const ID_UNIDADE_FEDERATIVA_DF = 7;

    /**
     * @var string
     */
    protected $table = 'tb_unidade_federativa';

    /**
     * @var string
     */
    protected $primaryKey = 'id_unidade_federativa';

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
        'id_unidade_federativa',
        'no_unidade_federativa',
        'sg_unidade_federativa',
    ];
}
