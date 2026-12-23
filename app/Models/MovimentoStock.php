<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class MovimentoStock
 * 
 * @property int $id
 * @property int $idMedicamento
 * @property int|null $idFornecedor
 * @property int|null $idVenda
 * @property int|null $idAdministracao
 * @property int $idColaborador
 * @property string $tipo
 * @property int $quantidade
 * @property Carbon $dataHora
 * @property string|null $lote
 * @property Carbon|null $dataValidade
 * @property string|null $observacoes
 * 
 * @property AdministracaoMedicamento|null $administracaoMedicamento
 * @property Colaborador $colaborador
 * @property Fornecedor|null $fornecedor
 * @property Medicamento $medicamento
 * @property Venda|null $venda
 *
 * @package App\Models
 */
class MovimentoStock extends Model
{
	protected $table = 'movimentosstock';
	public $timestamps = false;

	protected $casts = [
		'idMedicamento' => 'int',
		'idFornecedor' => 'int',
		'idVenda' => 'int',
		'idAdministracao' => 'int',
		'idColaborador' => 'int',
		'quantidade' => 'int',
		'dataHora' => 'datetime',
		'dataValidade' => 'datetime'
	];

	protected $fillable = [
		'idMedicamento',
		'idFornecedor',
		'idVenda',
		'idAdministracao',
		'idColaborador',
		'tipo',
		'quantidade',
		'dataHora',
		'lote',
		'dataValidade',
		'observacoes'
	];

	public function administracaoMedicamento()
	{
		return $this->belongsTo(AdministracaoMedicamento::class, 'idAdministracao');
	}

	public function colaborador()
	{
		return $this->belongsTo(Colaborador::class, 'idColaborador');
	}

	public function fornecedor()
	{
		return $this->belongsTo(Fornecedor::class, 'idFornecedor');
	}

	public function medicamento()
	{
		return $this->belongsTo(Medicamento::class, 'idMedicamento');
	}

	public function venda()
	{
		return $this->belongsTo(Venda::class, 'idVenda');
	}
}
