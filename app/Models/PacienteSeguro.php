<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class PacienteSeguro
 * 
 * @property int $id
 * @property int $idPaciente
 * @property int $idSeguro
 * @property string $numeroApolice
 * @property Carbon $validade
 * @property string $titularidade
 * 
 * @property Paciente $paciente
 * @property Seguro $seguro
 *
 * @package App\Models
 */
class PacienteSeguro extends Model
{
	protected $table = 'pacienteseguros';
	public $timestamps = false;

	protected $casts = [
		'idPaciente' => 'int',
		'idSeguro' => 'int',
		'validade' => 'datetime'
	];

	protected $fillable = [
		'idPaciente',
		'idSeguro',
		'numeroApolice',
		'validade',
		'titularidade'
	];

	public function paciente()
	{
		return $this->belongsTo(Paciente::class, 'idPaciente');
	}

	public function seguro()
	{
		return $this->belongsTo(Seguro::class, 'idSeguro');
	}
}
