<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Medicamento
 * 
 * @property int $id
 * @property string $nome
 * @property string $principioActivo
 * @property string $dosagem
 * @property string $formaFarmaceutica
 * @property string|null $fabricante
 * @property float $preco
 * @property bool $requerReceita
 * @property int $stockMinimo
 * 
 * @property Collection|AdministracaoMedicamento[] $administracoesMedicamento
 * @property Collection|ItemVenda[] $itensVenda
 * @property Collection|MovimentoStock[] $movimentosStock
 * @property Collection|PrescricaoMedicamento[] $prescricaoMedicamentos
 *
 * @package App\Models
 */
class Medicamento extends Model
{
	protected $table = 'medicamentos';
	public $timestamps = false;

	protected $casts = [
		'preco' => 'float',
		'requerReceita' => 'bool',
		'stockMinimo' => 'int'
	];

	protected $fillable = [
		'nome',
		'principioActivo',
		'dosagem',
		'formaFarmaceutica',
		'fabricante',
		'preco',
		'requerReceita',
		'stockMinimo'
	];

	public function administracoesMedicamento()
	{
		return $this->hasMany(AdministracaoMedicamento::class, 'idMedicamento');
	}

	public function itensVenda()
	{
		return $this->hasMany(ItemVenda::class, 'idMedicamento');
	}

	public function movimentosStock()
	{
		return $this->hasMany(MovimentoStock::class, 'idMedicamento');
	}

	public function prescricaoMedicamentos()
	{
		return $this->hasMany(PrescricaoMedicamento::class, 'idMedicamento');
	}
}
