<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Pagamento
 * 
 * @property int $id
 * @property int $idFactura
 * @property Carbon $data
 * @property float $valor
 * @property string $metodoPagamento
 * @property string|null $referencia
 * @property string $estado
 * 
 * @property Factura $factura
 *
 * @package App\Models
 */
class Pagamento extends Model
{
	protected $table = 'pagamentos';
	public $timestamps = false;

	protected $casts = [
		'idFactura' => 'int',
		'data' => 'datetime',
		'valor' => 'float'
	];

	protected $fillable = [
		'idFactura',
		'data',
		'valor',
		'metodoPagamento',
		'referencia',
		'estado'
	];

	public function factura()
	{
		return $this->belongsTo(Factura::class, 'idFactura');
	}
}
