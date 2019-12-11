<?php

namespace App\Modules\Importacao\Domain;

use App\Core\Traits\Uuids;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ImportacaoEntity
 * @package App\Modules\Importacao\Domain
 */
class ImportacaoEntity extends Model
{
    use Uuids;

    /**
     * @var string
     */
    protected $table = 'tb_importacao';

    /**
     * @var string
     */
    protected $primaryKey = 'id_importacao';

    /**
     * @var bool
     */
    public $incrementing = false;

    /**
     * @var string
     */
    protected $keyType = 'string';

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
        'no_importacao',
        'ds_cabecalho',
        'in_permite_idoso',
        'in_importar_telefone',
        'in_importar_email',
        'in_importar_endereco',
        'qt_sucesso',
        'qt_falha',
        'dt_exclusao',
        'dt_alteracao',
        'id_usuario',
    ];
}
