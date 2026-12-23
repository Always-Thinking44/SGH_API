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
 * @property Collection|Administracoesmedicamento[] $administracoesmedicamentos
 * @property Collection|Itensvenda[] $itensvendas
 * @property Collection|Movimentosstock[] $movimentosstocks
 * @property Collection|Prescricaomedicamento[] $prescricaomedicamentos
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

	public function administracoesmedicamentos()
	{
		return $this->hasMany(Administracoesmedicamento::class, 'idMedicamento');
	}

	public function itensvendas()
	{
		return $this->hasMany(Itensvenda::class, 'idMedicamento');
	}

	public function movimentosstocks()
	{
		return $this->hasMany(Movimentosstock::class, 'idMedicamento');
	}

	public function prescricaomedicamentos()
	{
		return $this->hasMany(Prescricaomedicamento::class, 'idMedicamento');
	}
}
