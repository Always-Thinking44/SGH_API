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
 * @property Colaboradore $colaboradore
 * @property Collection|Administracoesmedicamento[] $administracoesmedicamentos
 * @property Collection|Cirurgia[] $cirurgias
 * @property Collection|Triagen[] $triagens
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

	public function colaboradore()
	{
		return $this->belongsTo(Colaboradore::class, 'idColaborador');
	}

	public function administracoesmedicamentos()
	{
		return $this->hasMany(Administracoesmedicamento::class, 'idEnfermeiro');
	}

	public function cirurgias()
	{
		return $this->belongsToMany(Cirurgia::class, 'cirurgiaenfermeiros', 'idEnfermeiro', 'idCirurgia')
					->withPivot('id', 'funcao');
	}

	public function triagens()
	{
		return $this->hasMany(Triagen::class, 'idEnfermeiro');
	}
}
