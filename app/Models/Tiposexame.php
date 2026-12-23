<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Tiposexame
 * 
 * @property int $id
 * @property string $nome
 * @property string $categoria
 * @property string|null $descricao
 * @property string|null $preparacao
 * @property float $preco
 * @property int $prazoResultadoHoras
 * 
 * @property Collection|Exame[] $exames
 *
 * @package App\Models
 */
class Tiposexame extends Model
{
	protected $table = 'tiposexame';
	public $timestamps = false;

	protected $casts = [
		'preco' => 'float',
		'prazoResultadoHoras' => 'int'
	];

	protected $fillable = [
		'nome',
		'categoria',
		'descricao',
		'preparacao',
		'preco',
		'prazoResultadoHoras'
	];

	public function exames()
	{
		return $this->hasMany(Exame::class, 'idTipoExame');
	}
}
