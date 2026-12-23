<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ResultadoExame
 * 
 * @property int $id
 * @property int $idExame
 * @property int $idColaborador
 * @property Carbon $dataResultado
 * @property string|null $conclusao
 * @property string|null $observacoes
 * @property string|null $ficheiroResultado
 * 
 * @property Colaborador $colaborador
 * @property Exame $exame
 * @property Collection|ParametroResultado[] $parametrosResultado
 *
 * @package App\Models
 */
class ResultadoExame extends Model
{
	protected $table = 'resultadosexame';
	public $timestamps = false;

	protected $casts = [
		'idExame' => 'int',
		'idColaborador' => 'int',
		'dataResultado' => 'datetime'
	];

	protected $fillable = [
		'idExame',
		'idColaborador',
		'dataResultado',
		'conclusao',
		'observacoes',
		'ficheiroResultado'
	];

	public function colaborador()
	{
		return $this->belongsTo(Colaborador::class, 'idColaborador');
	}

	public function exame()
	{
		return $this->belongsTo(Exame::class, 'idExame');
	}

	public function parametrosResultado()
	{
		return $this->hasMany(ParametroResultado::class, 'idResultado');
	}
}
