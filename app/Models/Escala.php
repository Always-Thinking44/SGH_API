<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Escala
 * 
 * @property int $id
 * @property int $idColaborador
 * @property int $idTurno
 * @property int $idDepartamento
 * @property Carbon $data
 * @property string $tipo
 * @property string $estado
 * 
 * @property Colaborador $colaborador
 * @property Departamento $departamento
 * @property Turno $turno
 *
 * @package App\Models
 */
class Escala extends Model
{
	protected $table = 'escalas';
	public $timestamps = false;

	protected $casts = [
		'idColaborador' => 'int',
		'idTurno' => 'int',
		'idDepartamento' => 'int',
		'data' => 'datetime'
	];

	protected $fillable = [
		'idColaborador',
		'idTurno',
		'idDepartamento',
		'data',
		'tipo',
		'estado'
	];

	public function colaborador()
	{
		return $this->belongsTo(Colaborador::class, 'idColaborador');
	}

	public function departamento()
	{
		return $this->belongsTo(Departamento::class, 'idDepartamento');
	}

	public function turno()
	{
		return $this->belongsTo(Turno::class, 'idTurno');
	}
}
