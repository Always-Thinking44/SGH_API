<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Resultadosexame
 * 
 * @property int $id
 * @property int $idExame
 * @property int $idColaborador
 * @property Carbon $dataResultado
 * @property string|null $conclusao
 * @property string|null $observacoes
 * @property string|null $ficheiroResultado
 * 
 * @property Colaboradore $colaboradore
 * @property Exame $exame
 * @property Collection|Parametrosresultado[] $parametrosresultados
 *
 * @package App\Models
 */
class Resultadosexame extends Model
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

	public function colaboradore()
	{
		return $this->belongsTo(Colaboradore::class, 'idColaborador');
	}

	public function exame()
	{
		return $this->belongsTo(Exame::class, 'idExame');
	}

	public function parametrosresultados()
	{
		return $this->hasMany(Parametrosresultado::class, 'idResultado');
	}
}
