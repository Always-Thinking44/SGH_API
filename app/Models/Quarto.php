<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Quarto
 * 
 * @property int $id
 * @property int $idDepartamento
 * @property string $numero
 * @property string $tipo
 * @property int $capacidade
 * @property string $estado
 * 
 * @property Departamento $departamento
 * @property Collection|Leito[] $leitos
 *
 * @package App\Models
 */
class Quarto extends Model
{
	protected $table = 'quartos';
	public $timestamps = false;

	protected $casts = [
		'idDepartamento' => 'int',
		'capacidade' => 'int'
	];

	protected $fillable = [
		'idDepartamento',
		'numero',
		'tipo',
		'capacidade',
		'estado'
	];

	public function departamento()
	{
		return $this->belongsTo(Departamento::class, 'idDepartamento');
	}

	public function leitos()
	{
		return $this->hasMany(Leito::class, 'idQuarto');
	}
}
