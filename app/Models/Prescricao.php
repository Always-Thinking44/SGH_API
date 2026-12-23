<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Prescricao
 * 
 * @property int $id
 * @property int $idPaciente
 * @property int $idMedico
 * @property int|null $idConsulta
 * @property int|null $idInternamento
 * @property Carbon $data
 * @property string|null $observacoes
 * 
 * @property Consulta|null $consulta
 * @property Internamento|null $internamento
 * @property Medico $medico
 * @property Paciente $paciente
 * @property Collection|PrescricaoMedicamento[] $prescricaoMedicamentos
 * @property Collection|Venda[] $vendas
 *
 * @package App\Models
 */
class Prescricao extends Model
{
	protected $table = 'prescricoes';
	public $timestamps = false;

	protected $casts = [
		'idPaciente' => 'int',
		'idMedico' => 'int',
		'idConsulta' => 'int',
		'idInternamento' => 'int',
		'data' => 'datetime'
	];

	protected $fillable = [
		'idPaciente',
		'idMedico',
		'idConsulta',
		'idInternamento',
		'data',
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

	public function prescricaoMedicamentos()
	{
		return $this->hasMany(PrescricaoMedicamento::class, 'idPrescricao');
	}

	public function vendas()
	{
		return $this->hasMany(Venda::class, 'idPrescricao');
	}
}
