<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Amostra
 * 
 * @property int $id
 * @property int $idExame
 * @property int $idColaborador
 * @property string $tipoAmostra
 * @property Carbon $dataHoraColheita
 * @property string $estado
 * 
 * @property Colaborador $colaborador
 * @property Exame $exame
 *
 * @package App\Models
 */
class Amostra extends Model
{
	protected $table = 'amostras';
	public $timestamps = false;

	protected $casts = [
		'idExame' => 'int',
		'idColaborador' => 'int',
		'dataHoraColheita' => 'datetime'
	];

	protected $fillable = [
		'idExame',
		'idColaborador',
		'tipoAmostra',
		'dataHoraColheita',
		'estado'
	];

	public function colaborador()
	{
		return $this->belongsTo(Colaborador::class, 'idColaborador');
	}

	public function exame()
	{
		return $this->belongsTo(Exame::class, 'idExame');
	}
}
