<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Marcaco
 * 
 * @property int $id
 * @property int $idPaciente
 * @property int $idMedico
 * @property int $idEspecialidade
 * @property int|null $idUtilizador
 * @property Carbon $data
 * @property Carbon $horaInicio
 * @property Carbon $horaFim
 * @property string|null $motivo
 * @property string $estado
 * @property Carbon $dataCriacao
 * 
 * @property Especialidade $especialidade
 * @property Medico $medico
 * @property Paciente $paciente
 * @property Utilizadore|null $utilizadore
 * @property Consulta|null $consulta
 *
 * @package App\Models
 */
class Marcaco extends Model
{
	protected $table = 'marcacoes';
	public $timestamps = false;

	protected $casts = [
		'idPaciente' => 'int',
		'idMedico' => 'int',
		'idEspecialidade' => 'int',
		'idUtilizador' => 'int',
		'data' => 'datetime',
		'horaInicio' => 'datetime',
		'horaFim' => 'datetime',
		'dataCriacao' => 'datetime'
	];

	protected $fillable = [
		'idPaciente',
		'idMedico',
		'idEspecialidade',
		'idUtilizador',
		'data',
		'horaInicio',
		'horaFim',
		'motivo',
		'estado',
		'dataCriacao'
	];

	public function especialidade()
	{
		return $this->belongsTo(Especialidade::class, 'idEspecialidade');
	}

	public function medico()
	{
		return $this->belongsTo(Medico::class, 'idMedico');
	}

	public function paciente()
	{
		return $this->belongsTo(Paciente::class, 'idPaciente');
	}

	public function utilizadore()
	{
		return $this->belongsTo(Utilizadore::class, 'idUtilizador');
	}

	public function consulta()
	{
		return $this->hasOne(Consulta::class, 'idMarcacao');
	}
}
