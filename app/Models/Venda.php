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
 * @property Colaborador $colaborador
 * @property Paciente|null $paciente
 * @property Prescricao|null $prescricao
 * @property Collection|ItemFactura[] $itensFactura
 * @property Collection|ItemVenda[] $itensVenda
 * @property Collection|MovimentoStock[] $movimentosStock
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

	public function colaborador()
	{
		return $this->belongsTo(Colaborador::class, 'idColaborador');
	}

	public function paciente()
	{
		return $this->belongsTo(Paciente::class, 'idPaciente');
	}

	public function prescricao()
	{
		return $this->belongsTo(Prescricao::class, 'idPrescricao');
	}

	public function itensFactura()
	{
		return $this->hasMany(ItemFactura::class, 'idVenda');
	}

	public function itensVenda()
	{
		return $this->hasMany(ItemVenda::class, 'idVenda');
	}

	public function movimentosStock()
	{
		return $this->hasMany(MovimentoStock::class, 'idVenda');
	}
}
