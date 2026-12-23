<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Venda
 * 
 * @property int $id
 * @property int $idColaborador
 * @property int|null $idPaciente
 * @property int|null $idPrescricao
 * @property Carbon $dataHora
 * @property string|null $nomeCliente
 * @property float $valorTotal
 * @property string $metodoPagamento
 * @property string $estado
 * 
 * @property Colaboradore $colaboradore
 * @property Paciente|null $paciente
 * @property Prescrico|null $prescrico
 * @property Collection|Itensfactura[] $itensfacturas
 * @property Collection|Itensvenda[] $itensvendas
 * @property Collection|Movimentosstock[] $movimentosstocks
 *
 * @package App\Models
 */
class Venda extends Model
{
	protected $table = 'vendas';
	public $timestamps = false;

	protected $casts = [
		'idColaborador' => 'int',
		'idPaciente' => 'int',
		'idPrescricao' => 'int',
		'dataHora' => 'datetime',
		'valorTotal' => 'float'
	];

	protected $fillable = [
		'idColaborador',
		'idPaciente',
		'idPrescricao',
		'dataHora',
		'nomeCliente',
		'valorTotal',
		'metodoPagamento',
		'estado'
	];

	public function colaboradore()
	{
		return $this->belongsTo(Colaboradore::class, 'idColaborador');
	}

	public function paciente()
	{
		return $this->belongsTo(Paciente::class, 'idPaciente');
	}

	public function prescrico()
	{
		return $this->belongsTo(Prescrico::class, 'idPrescricao');
	}

	public function itensfacturas()
	{
		return $this->hasMany(Itensfactura::class, 'idVenda');
	}

	public function itensvendas()
	{
		return $this->hasMany(Itensvenda::class, 'idVenda');
	}

	public function movimentosstocks()
	{
		return $this->hasMany(Movimentosstock::class, 'idVenda');
	}
}
