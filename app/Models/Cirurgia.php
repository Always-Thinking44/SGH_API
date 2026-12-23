<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Cirurgia
 * 
 * @property int $id
 * @property int $idPaciente
 * @property int $idSala
 * @property int|null $idInternamento
 * @property string $tipo
 * @property Carbon $data
 * @property Carbon $horaInicio
 * @property Carbon|null $horaFim
 * @property string $estado
 * @property string|null $observacoes
 * @property float $valor
 * 
 * @property Internamento|null $internamento
 * @property Paciente $paciente
 * @property Salascirurgium $salascirurgium
 * @property Collection|Enfermeiro[] $enfermeiros
 * @property Collection|Medico[] $medicos
 * @property Collection|Itensfactura[] $itensfacturas
 *
 * @package App\Models
 */
class Cirurgia extends Model
{
	protected $table = 'cirurgias';
	public $timestamps = false;

	protected $casts = [
		'idPaciente' => 'int',
		'idSala' => 'int',
		'idInternamento' => 'int',
		'data' => 'datetime',
		'horaInicio' => 'datetime',
		'horaFim' => 'datetime',
		'valor' => 'float'
	];

	protected $fillable = [
		'idPaciente',
		'idSala',
		'idInternamento',
		'tipo',
		'data',
		'horaInicio',
		'horaFim',
		'estado',
		'observacoes',
		'valor'
	];

	public function internamento()
	{
		return $this->belongsTo(Internamento::class, 'idInternamento');
	}

	public function paciente()
	{
		return $this->belongsTo(Paciente::class, 'idPaciente');
	}

	public function salascirurgium()
	{
		return $this->belongsTo(Salascirurgium::class, 'idSala');
	}

	public function enfermeiros()
	{
		return $this->belongsToMany(Enfermeiro::class, 'cirurgiaenfermeiros', 'idCirurgia', 'idEnfermeiro')
					->withPivot('id', 'funcao');
	}

	public function medicos()
	{
		return $this->belongsToMany(Medico::class, 'cirurgiamedicos', 'idCirurgia', 'idMedico')
					->withPivot('id', 'funcao');
	}

	public function itensfacturas()
	{
		return $this->hasMany(Itensfactura::class, 'idCirurgia');
	}
}
