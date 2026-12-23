<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class ParametroResultado
 * 
 * @property int $id
 * @property int $idResultado
 * @property string $parametro
 * @property string $valor
 * @property string|null $unidade
 * @property string|null $valorReferencia
 * @property string $indicador
 * 
 * @property ResultadoExame $resultadoExame
 *
 * @package App\Models
 */
class ParametroResultado extends Model
{
	protected $table = 'parametrosresultado';
	public $timestamps = false;

	protected $casts = [
		'idResultado' => 'int'
	];

	protected $fillable = [
		'idResultado',
		'parametro',
		'valor',
		'unidade',
		'valorReferencia',
		'indicador'
	];

	public function resultadoExame()
	{
		return $this->belongsTo(ResultadoExame::class, 'idResultado');
	}
}
