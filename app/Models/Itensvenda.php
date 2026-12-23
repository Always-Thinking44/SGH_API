<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Itensvenda
 * 
 * @property int $id
 * @property int $idVenda
 * @property int $idMedicamento
 * @property int $quantidade
 * @property float $precoUnitario
 * 
 * @property Medicamento $medicamento
 * @property Venda $venda
 *
 * @package App\Models
 */
class Itensvenda extends Model
{
	protected $table = 'itensvenda';
	public $timestamps = false;

	protected $casts = [
		'idVenda' => 'int',
		'idMedicamento' => 'int',
		'quantidade' => 'int',
		'precoUnitario' => 'float'
	];

	protected $fillable = [
		'idVenda',
		'idMedicamento',
		'quantidade',
		'precoUnitario'
	];

	public function medicamento()
	{
		return $this->belongsTo(Medicamento::class, 'idMedicamento');
	}

	public function venda()
	{
		return $this->belongsTo(Venda::class, 'idVenda');
	}
}
