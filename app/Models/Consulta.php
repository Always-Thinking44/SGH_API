<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Consulta
 * 
 * @property int $id
 * @property int|null $idMarcacao
 * @property int $idPaciente
 * @property int $idMedico
 * @property int $idEspecialidade
 * @property int|null $idEpisodio
 * @property Carbon $data
 * @property Carbon $horaInicio
 * @property Carbon|null $horaFim
 * @property string|null $motivo
 * @property string|null $observacoes
 * @property string $estado
 * @property float $valor
 * 
 * @property Episodiosurgencium|null $episodiosurgencium
 * @property Especialidade $especialidade
 * @property Marcaco|null $marcaco
 * @property Medico $medico
 * @property Paciente $paciente
 * @property Collection|Diagnostico[] $diagnosticos
 * @property Collection|Exame[] $exames
 * @property Collection|Itensfactura[] $itensfacturas
 * @property Collection|Prescrico[] $prescricos
 *
 * @package App\Models
 */
class Consulta extends Model
{
	protected $table = 'consultas';
	public $timestamps = false;

	protected $casts = [
		'idMarcacao' => 'int',
		'idPaciente' => 'int',
		'idMedico' => 'int',
		'idEspecialidade' => 'int',
		'idEpisodio' => 'int',
		'data' => 'datetime',
		'horaInicio' => 'datetime',
		'horaFim' => 'datetime',
		'valor' => 'float'
	];

	protected $fillable = [
		'idMarcacao',
		'idPaciente',
		'idMedico',
		'idEspecialidade',
		'idEpisodio',
		'data',
		'horaInicio',
		'horaFim',
		'motivo',
		'observacoes',
		'estado',
		'valor'
	];

	public function episodiosurgencium()
	{
		return $this->belongsTo(Episodiosurgencium::class, 'idEpisodio');
	}

	public function especialidade()
	{
		return $this->belongsTo(Especialidade::class, 'idEspecialidade');
	}

	public function marcaco()
	{
		return $this->belongsTo(Marcaco::class, 'idMarcacao');
	}

	public function medico()
	{
		return $this->belongsTo(Medico::class, 'idMedico');
	}

	public function paciente()
	{
		return $this->belongsTo(Paciente::class, 'idPaciente');
	}

	public function diagnosticos()
	{
		return $this->hasMany(Diagnostico::class, 'idConsulta');
	}

	public function exames()
	{
		return $this->hasMany(Exame::class, 'idConsulta');
	}

	public function itensfacturas()
	{
		return $this->hasMany(Itensfactura::class, 'idConsulta');
	}

	public function prescricos()
	{
		return $this->hasMany(Prescrico::class, 'idConsulta');
	}
}
