<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Exame
 * 
 * @property int $id
 * @property int $idPaciente
 * @property int $idMedico
 * @property int $idTipoExame
 * @property int|null $idConsulta
 * @property int|null $idEpisodio
 * @property int|null $idInternamento
 * @property Carbon $dataSolicitacao
 * @property Carbon|null $dataRealizacao
 * @property string $prioridade
 * @property string $estado
 * @property string|null $observacoes
 * @property float $valor
 * 
 * @property Consulta|null $consulta
 * @property Episodiosurgencium|null $episodiosurgencium
 * @property Internamento|null $internamento
 * @property Medico $medico
 * @property Paciente $paciente
 * @property Tiposexame $tiposexame
 * @property Collection|Amostra[] $amostras
 * @property Collection|Itensfactura[] $itensfacturas
 * @property Resultadosexame|null $resultadosexame
 *
 * @package App\Models
 */
class Exame extends Model
{
	protected $table = 'exames';
	public $timestamps = false;

	protected $casts = [
		'idPaciente' => 'int',
		'idMedico' => 'int',
		'idTipoExame' => 'int',
		'idConsulta' => 'int',
		'idEpisodio' => 'int',
		'idInternamento' => 'int',
		'dataSolicitacao' => 'datetime',
		'dataRealizacao' => 'datetime',
		'valor' => 'float'
	];

	protected $fillable = [
		'idPaciente',
		'idMedico',
		'idTipoExame',
		'idConsulta',
		'idEpisodio',
		'idInternamento',
		'dataSolicitacao',
		'dataRealizacao',
		'prioridade',
		'estado',
		'observacoes',
		'valor'
	];

	public function consulta()
	{
		return $this->belongsTo(Consulta::class, 'idConsulta');
	}

	public function episodiosurgencium()
	{
		return $this->belongsTo(Episodiosurgencium::class, 'idEpisodio');
	}

	public function internamento()
	{
		return $this->belongsTo(Internamento::class, 'idInternamento');
	}

	public function medico()
	{
		return $this->belongsTo(Medico::class, 'idMedico');
	}

	public function paciente()
	{
		return $this->belongsTo(Paciente::class, 'idPaciente');
	}

	public function tiposexame()
	{
		return $this->belongsTo(Tiposexame::class, 'idTipoExame');
	}

	public function amostras()
	{
		return $this->hasMany(Amostra::class, 'idExame');
	}

	public function itensfacturas()
	{
		return $this->hasMany(Itensfactura::class, 'idExame');
	}

	public function resultadosexame()
	{
		return $this->hasOne(Resultadosexame::class, 'idExame');
	}
}
