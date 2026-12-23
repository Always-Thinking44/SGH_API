<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Funcionario
 * 
 * @property int $id
 * @property int $idColaborador
 * @property string $cargo
 * @property float $salario
 * 
 * @property Colaboradore $colaboradore
 *
 * @package App\Models
 */
class Funcionario extends Model
{
	protected $table = 'funcionarios';
	public $timestamps = false;

	protected $casts = [
		'idColaborador' => 'int',
		'salario' => 'float'
	];

	protected $fillable = [
		'idColaborador',
		'cargo',
		'salario'
	];

	public function colaboradore()
	{
		return $this->belongsTo(Colaboradore::class, 'idColaborador');
	}
}
