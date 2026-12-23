<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Internamento
 * 
 * @property int $id
 * @property int $idPaciente
 * @property int $idLeito
 * @property int $idMedico
 * @property int|null $idEpisodio
 * @property Carbon $dataEntrada
 * @property Carbon|null $dataSaida
 * @property string $motivo
 * @property string|null $diagnosticoInicial
 * @property string|null $observacoes
 * @property string $estado
 * 
 * @property Episodiosurgencium|null $episodiosurgencium
 * @property Leito $leito
 * @property Medico $medico
 * @property Paciente $paciente
 * @property Collection|Administracoesmedicamento[] $administracoesmedicamentos
 * @property Collection|Cirurgia[] $cirurgias
 * @property Collection|Diagnostico[] $diagnosticos
 * @property Collection|Exame[] $exames
 * @property Collection|Itensfactura[] $itensfacturas
 * @property Collection|Prescrico[] $prescricos
 *
 * @package App\Models
 */
class Internamento extends Model
{
	protected $table = 'internamentos';
	public $timestamps = false;

	protected $casts = [
		'idPaciente' => 'int',
		'idLeito' => 'int',
		'idMedico' => 'int',
		'idEpisodio' => 'int',
		'dataEntrada' => 'datetime',
		'dataSaida' => 'datetime'
	];

	protected $fillable = [
		'idPaciente',
		'idLeito',
		'idMedico',
		'idEpisodio',
		'dataEntrada',
		'dataSaida',
		'motivo',
		'diagnosticoInicial',
		'observacoes',
		'estado'
	];

	public function episodiosurgencium()
	{
		return $this->belongsTo(Episodiosurgencium::class, 'idEpisodio');
	}

	public function leito()
	{
		return $this->belongsTo(Leito::class, 'idLeito');
	}

	public function medico()
	{
		return $this->belongsTo(Medico::class, 'idMedico');
	}

	public function paciente()
	{
		return $this->belongsTo(Paciente::class, 'idPaciente');
	}

	public function administracoesmedicamentos()
	{
		return $this->hasMany(Administracoesmedicamento::class, 'idInternamento');
	}

	public function cirurgias()
	{
		return $this->hasMany(Cirurgia::class, 'idInternamento');
	}

	public function diagnosticos()
	{
		return $this->hasMany(Diagnostico::class, 'idInternamento');
	}

	public function exames()
	{
		return $this->hasMany(Exame::class, 'idInternamento');
	}

	public function itensfacturas()
	{
		return $this->hasMany(Itensfactura::class, 'idInternamento');
	}

	public function prescricos()
	{
		return $this->hasMany(Prescrico::class, 'idInternamento');
	}
}
