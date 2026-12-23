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
 * @property Colaborador $colaborador
 * @property Collection|Cirurgia[] $cirurgias
 * @property Collection|Consulta[] $consultas
 * @property Collection|Diagnostico[] $diagnosticos
 * @property Collection|Exame[] $exames
 * @property Collection|HorarioAtendimento[] $horariosAtendimento
 * @property Collection|Internamento[] $internamentos
 * @property Collection|Marcacao[] $marcacoes
 * @property Collection|Especialidade[] $especialidades
 * @property Collection|Prescricao[] $prescricoes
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

	public function colaborador()
	{
		return $this->belongsTo(Colaborador::class, 'idColaborador');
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

	public function horariosAtendimento()
	{
		return $this->hasMany(HorarioAtendimento::class, 'idMedico');
	}

	public function internamentos()
	{
		return $this->hasMany(Internamento::class, 'idMedico');
	}

	public function marcacoes()
	{
		return $this->hasMany(Marcacao::class, 'idMedico');
	}

	public function especialidades()
	{
		return $this->belongsToMany(Especialidade::class, 'medicoespecialidades', 'idMedico', 'idEspecialidade')
					->withPivot('id', 'dataInicio');
	}

	public function prescricoes()
	{
		return $this->hasMany(Prescricao::class, 'idMedico');
	}
}
