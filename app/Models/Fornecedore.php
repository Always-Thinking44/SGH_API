<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Fornecedore
 * 
 * @property int $id
 * @property string $nome
 * @property string $nif
 * @property string|null $telefone
 * @property string|null $email
 * @property string|null $morada
 * 
 * @property Collection|Movimentosstock[] $movimentosstocks
 *
 * @package App\Models
 */
class Fornecedore extends Model
{
	protected $table = 'fornecedores';
	public $timestamps = false;

	protected $fillable = [
		'nome',
		'nif',
		'telefone',
		'email',
		'morada'
	];

	public function movimentosstocks()
	{
		return $this->hasMany(Movimentosstock::class, 'idFornecedor');
	}
}
