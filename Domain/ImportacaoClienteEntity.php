<?php

namespace App\Modules\Importacao\Domain;

use App\Core\Traits\Uuids;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ImportacaoClienteEntity
 * @package App\Modules\Importacao\Domain
 */
class ImportacaoClienteEntity extends Model
{
    use Uuids;

    /**
     * @var bool
     */
    public $incrementing = false;
    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = false;
    /**
     * @var string
     */
    protected $table = 'tb_importacao_cliente';
    /**
     * @var string
     */
    protected $primaryKey = 'id_importacao_cliente';
    /**
     * @var string
     */
    protected $keyType = 'string';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id_importacao',
        'id_cliente',
    ];
}
