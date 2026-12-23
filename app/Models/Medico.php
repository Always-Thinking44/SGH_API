<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Medico
 * 
 * @property int $id
 * @property int $idColaborador
 * @property string $numeroOrdemMedicos
 * 
 * @property Colaboradore $colaboradore
 * @property Collection|Cirurgia[] $cirurgias
 * @property Collection|Consulta[] $consultas
 * @property Collection|Diagnostico[] $diagnosticos
 * @property Collection|Exame[] $exames
 * @property Collection|Horariosatendimento[] $horariosatendimentos
 * @property Collection|Internamento[] $internamentos
 * @property Collection|Marcaco[] $marcacos
 * @property Collection|Especialidade[] $especialidades
 * @property Collection|Prescrico[] $prescricos
 *
 * @package App\Models
 */
class Medico extends Model
{
	protected $table = 'medicos';
	public $timestamps = false;

	protected $casts = [
		'idColaborador' => 'int'
	];

	protected $fillable = [
		'idColaborador',
		'numeroOrdemMedicos'
	];

	public function colaboradore()
	{
		return $this->belongsTo(Colaboradore::class, 'idColaborador');
	}

	public function cirurgias()
	{
		return $this->belongsToMany(Cirurgia::class, 'cirurgiamedicos', 'idMedico', 'idCirurgia')
					->withPivot('id', 'funcao');
	}

	public function consultas()
	{
		return $this->hasMany(Consulta::class, 'idMedico');
	}

	public function diagnosticos()
	{
		return $this->hasMany(Diagnostico::class, 'idMedico');
	}

	public function exames()
	{
		return $this->hasMany(Exame::class, 'idMedico');
	}

	public function horariosatendimentos()
	{
		return $this->hasMany(Horariosatendimento::class, 'idMedico');
	}

	public function internamentos()
	{
		return $this->hasMany(Internamento::class, 'idMedico');
	}

	public function marcacos()
	{
		return $this->hasMany(Marcaco::class, 'idMedico');
	}

	public function especialidades()
	{
		return $this->belongsToMany(Especialidade::class, 'medicoespecialidades', 'idMedico', 'idEspecialidade')
					->withPivot('id', 'dataInicio');
	}

	public function prescricos()
	{
		return $this->hasMany(Prescrico::class, 'idMedico');
	}
}
