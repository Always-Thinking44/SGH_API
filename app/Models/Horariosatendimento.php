<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Horariosatendimento
 * 
 * @property int $id
 * @property int $idMedico
 * @property string $diaSemana
 * @property Carbon $horaInicio
 * @property Carbon $horaFim
 * @property int $duracaoConsulta
 * 
 * @property Medico $medico
 *
 * @package App\Models
 */
class Horariosatendimento extends Model
{
	protected $table = 'horariosatendimento';
	public $timestamps = false;

	protected $casts = [
		'idMedico' => 'int',
		'horaInicio' => 'datetime',
		'horaFim' => 'datetime',
		'duracaoConsulta' => 'int'
	];

	protected $fillable = [
		'idMedico',
		'diaSemana',
		'horaInicio',
		'horaFim',
		'duracaoConsulta'
	];

	public function medico()
	{
		return $this->belongsTo(Medico::class, 'idMedico');
	}
}
