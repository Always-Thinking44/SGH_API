<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Factura
 * 
 * @property int $id
 * @property int $idPaciente
 * @property int|null $idSeguro
 * @property string $numero
 * @property Carbon $dataEmissao
 * @property Carbon $dataVencimento
 * @property float $valorTotal
 * @property string $estado
 * 
 * @property Paciente $paciente
 * @property Seguro|null $seguro
 * @property Collection|Itensfactura[] $itensfacturas
 * @property Collection|Pagamento[] $pagamentos
 *
 * @package App\Models
 */
class Factura extends Model
{
	protected $table = 'facturas';
	public $timestamps = false;

	protected $casts = [
		'idPaciente' => 'int',
		'idSeguro' => 'int',
		'dataEmissao' => 'datetime',
		'dataVencimento' => 'datetime',
		'valorTotal' => 'float'
	];

	protected $fillable = [
		'idPaciente',
		'idSeguro',
		'numero',
		'dataEmissao',
		'dataVencimento',
		'valorTotal',
		'estado'
	];

	public function paciente()
	{
		return $this->belongsTo(Paciente::class, 'idPaciente');
	}

	public function seguro()
	{
		return $this->belongsTo(Seguro::class, 'idSeguro');
	}

	public function itensfacturas()
	{
		return $this->hasMany(Itensfactura::class, 'idFactura');
	}

	public function pagamentos()
	{
		return $this->hasMany(Pagamento::class, 'idFactura');
	}
}
