<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Turno
 * 
 * @property int $id
 * @property string $nome
 * @property Carbon $horaInicio
 * @property Carbon $horaFim
 * 
 * @property Collection|Escala[] $escalas
 *
 * @package App\Models
 */
class Turno extends Model
{
	protected $table = 'turnos';
	public $timestamps = false;

	protected $casts = [
		'horaInicio' => 'datetime',
		'horaFim' => 'datetime'
	];

	protected $fillable = [
		'nome',
		'horaInicio',
		'horaFim'
	];

	public function escalas()
	{
		return $this->hasMany(Escala::class, 'idTurno');
	}
}
