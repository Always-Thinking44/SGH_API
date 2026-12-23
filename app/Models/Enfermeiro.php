<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Enfermeiro
 * 
 * @property int $id
 * @property int $idColaborador
 * @property string $numeroOrdemEnfermagem
 * 
 * @property Colaborador $colaborador
 * @property Collection|AdministracaoMedicamento[] $administracoesMedicamento
 * @property Collection|Cirurgia[] $cirurgias
 * @property Collection|Triagem[] $triagens
 *
 * @package App\Models
 */
class Enfermeiro extends Model
{
	protected $table = 'enfermeiros';
	public $timestamps = false;

	protected $casts = [
		'idColaborador' => 'int'
	];

	protected $fillable = [
		'idColaborador',
		'numeroOrdemEnfermagem'
	];

	public function colaborador()
	{
		return $this->belongsTo(Colaborador::class, 'idColaborador');
	}

	public function administracoesMedicamento()
	{
		return $this->hasMany(AdministracaoMedicamento::class, 'idEnfermeiro');
	}

	public function cirurgias()
	{
		return $this->belongsToMany(Cirurgia::class, 'cirurgiaenfermeiros', 'idEnfermeiro', 'idCirurgia')
					->withPivot('id', 'funcao');
	}

	public function triagens()
	{
		return $this->hasMany(Triagem::class, 'idEnfermeiro');
	}
}
