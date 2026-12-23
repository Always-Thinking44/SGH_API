<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Itensfactura
 * 
 * @property int $id
 * @property int $idFactura
 * @property int|null $idConsulta
 * @property int|null $idExame
 * @property int|null $idCirurgia
 * @property int|null $idInternamento
 * @property int|null $idVenda
 * @property string $descricao
 * @property int $quantidade
 * @property float $precoUnitario
 * 
 * @property Cirurgia|null $cirurgia
 * @property Consulta|null $consulta
 * @property Exame|null $exame
 * @property Factura $factura
 * @property Internamento|null $internamento
 * @property Venda|null $venda
 *
 * @package App\Models
 */
class Itensfactura extends Model
{
	protected $table = 'itensfactura';
	public $timestamps = false;

	protected $casts = [
		'idFactura' => 'int',
		'idConsulta' => 'int',
		'idExame' => 'int',
		'idCirurgia' => 'int',
		'idInternamento' => 'int',
		'idVenda' => 'int',
		'quantidade' => 'int',
		'precoUnitario' => 'float'
	];

	protected $fillable = [
		'idFactura',
		'idConsulta',
		'idExame',
		'idCirurgia',
		'idInternamento',
		'idVenda',
		'descricao',
		'quantidade',
		'precoUnitario'
	];

	public function cirurgia()
	{
		return $this->belongsTo(Cirurgia::class, 'idCirurgia');
	}

	public function consulta()
	{
		return $this->belongsTo(Consulta::class, 'idConsulta');
	}

	public function exame()
	{
		return $this->belongsTo(Exame::class, 'idExame');
	}

	public function factura()
	{
		return $this->belongsTo(Factura::class, 'idFactura');
	}

	public function internamento()
	{
		return $this->belongsTo(Internamento::class, 'idInternamento');
	}

	public function venda()
	{
		return $this->belongsTo(Venda::class, 'idVenda');
	}
}
