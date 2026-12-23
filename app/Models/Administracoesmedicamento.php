<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Administracoesmedicamento
 * 
 * @property int $id
 * @property int $idPaciente
 * @property int $idMedicamento
 * @property int $idEnfermeiro
 * @property int $idInternamento
 * @property Carbon $data
 * @property Carbon $hora
 * @property string $dose
 * @property string $viaAdministracao
 * @property string|null $observacoes
 * 
 * @property Enfermeiro $enfermeiro
 * @property Internamento $internamento
 * @property Medicamento $medicamento
 * @property Paciente $paciente
 * @property Collection|Movimentosstock[] $movimentosstocks
 *
 * @package App\Models
 */
class Administracoesmedicamento extends Model
{
	protected $table = 'administracoesmedicamento';
	public $timestamps = false;

	protected $casts = [
		'idPaciente' => 'int',
		'idMedicamento' => 'int',
		'idEnfermeiro' => 'int',
		'idInternamento' => 'int',
		'data' => 'datetime',
		'hora' => 'datetime'
	];

	protected $fillable = [
		'idPaciente',
		'idMedicamento',
		'idEnfermeiro',
		'idInternamento',
		'data',
		'hora',
		'dose',
		'viaAdministracao',
		'observacoes'
	];

	public function enfermeiro()
	{
		return $this->belongsTo(Enfermeiro::class, 'idEnfermeiro');
	}

	public function internamento()
	{
		return $this->belongsTo(Internamento::class, 'idInternamento');
	}

	public function medicamento()
	{
		return $this->belongsTo(Medicamento::class, 'idMedicamento');
	}

	public function paciente()
	{
		return $this->belongsTo(Paciente::class, 'idPaciente');
	}

	public function movimentosstocks()
	{
		return $this->hasMany(Movimentosstock::class, 'idAdministracao');
	}
}
