<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Salascirurgium
 * 
 * @property int $id
 * @property int $idDepartamento
 * @property string $numero
 * @property string $tipo
 * @property string $estado
 * 
 * @property Departamento $departamento
 * @property Collection|Cirurgia[] $cirurgias
 *
 * @package App\Models
 */
class Salascirurgium extends Model
{
	protected $table = 'salascirurgia';
	public $timestamps = false;

	protected $casts = [
		'idDepartamento' => 'int'
	];

	protected $fillable = [
		'idDepartamento',
		'numero',
		'tipo',
		'estado'
	];

	public function departamento()
	{
		return $this->belongsTo(Departamento::class, 'idDepartamento');
	}

	public function cirurgias()
	{
		return $this->hasMany(Cirurgia::class, 'idSala');
	}
}
