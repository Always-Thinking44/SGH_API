<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Parametrosresultado
 * 
 * @property int $id
 * @property int $idResultado
 * @property string $parametro
 * @property string $valor
 * @property string|null $unidade
 * @property string|null $valorReferencia
 * @property string $indicador
 * 
 * @property Resultadosexame $resultadosexame
 *
 * @package App\Models
 */
class Parametrosresultado extends Model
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

	public function resultadosexame()
	{
		return $this->belongsTo(Resultadosexame::class, 'idResultado');
	}
}
