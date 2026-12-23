<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Perfi
 * 
 * @property int $id
 * @property string $nome
 * @property string|null $descricao
 * 
 * @property Collection|Permisso[] $permissos
 * @property Collection|Utilizadore[] $utilizadores
 *
 * @package App\Models
 */
class Perfi extends Model
{
	protected $table = 'perfis';
	public $timestamps = false;

	protected $fillable = [
		'nome',
		'descricao'
	];

	public function permissos()
	{
		return $this->belongsToMany(Permisso::class, 'perfilpermissoes', 'idPerfil', 'idPermissao')
					->withPivot('id');
	}

	public function utilizadores()
	{
		return $this->hasMany(Utilizadore::class, 'idPerfil');
	}
}
