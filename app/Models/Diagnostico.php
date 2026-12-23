<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Diagnostico
 * 
 * @property int $id
 * @property int $idPaciente
 * @property int $idMedico
 * @property int|null $idConsulta
 * @property int|null $idInternamento
 * @property string $codigoCID
 * @property string $descricao
 * @property Carbon $dataDiagnostico
 * @property string|null $observacoes
 * 
 * @property Consulta|null $consulta
 * @property Internamento|null $internamento
 * @property Medico $medico
 * @property Paciente $paciente
 *
 * @package App\Models
 */
class Diagnostico extends Model
{
	protected $table = 'diagnosticos';
	public $timestamps = false;

	protected $casts = [
		'idPaciente' => 'int',
		'idMedico' => 'int',
		'idConsulta' => 'int',
		'idInternamento' => 'int',
		'dataDiagnostico' => 'datetime'
	];

	protected $fillable = [
		'idPaciente',
		'idMedico',
		'idConsulta',
		'idInternamento',
		'codigoCID',
		'descricao',
		'dataDiagnostico',
		'observacoes'
	];

	public function consulta()
	{
		return $this->belongsTo(Consulta::class, 'idConsulta');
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
}
