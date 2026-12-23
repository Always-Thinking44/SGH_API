<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Ausencia
 * 
 * @property int $id
 * @property int $idColaborador
 * @property string $tipo
 * @property Carbon $dataInicio
 * @property Carbon $dataFim
 * @property string|null $observacoes
 * 
 * @property Colaboradore $colaboradore
 *
 * @package App\Models
 */
class Ausencia extends Model
{
	protected $table = 'ausencias';
	public $timestamps = false;

	protected $casts = [
		'idColaborador' => 'int',
		'dataInicio' => 'datetime',
		'dataFim' => 'datetime'
	];

	protected $fillable = [
		'idColaborador',
		'tipo',
		'dataInicio',
		'dataFim',
		'observacoes'
	];

	public function colaboradore()
	{
		return $this->belongsTo(Colaboradore::class, 'idColaborador');
	}
}
