<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Especialidade
 * 
 * @property int $id
 * @property string $nome
 * @property string|null $descricao
 * 
 * @property Collection|Consulta[] $consultas
 * @property Collection|Marcacao[] $marcacoes
 * @property Collection|Medico[] $medicos
 *
 * @package App\Models
 */
class Especialidade extends Model
{
	protected $table = 'especialidades';
	public $timestamps = false;

	protected $fillable = [
		'nome',
		'descricao'
	];

	public function consultas()
	{
		return $this->hasMany(Consulta::class, 'idEspecialidade');
	}

	public function marcacoes()
	{
		return $this->hasMany(Marcacao::class, 'idEspecialidade');
	}

	public function medicos()
	{
		return $this->belongsToMany(Medico::class, 'medicoespecialidades', 'idEspecialidade', 'idMedico')
					->withPivot('id', 'dataInicio');
	}
}
