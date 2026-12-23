<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Perfil
 * 
 * @property int $id
 * @property string $nome
 * @property string|null $descricao
 * 
 * @property Collection|Permissao[] $permissoes
 * @property Collection|Utilizador[] $utilizadores
 *
 * @package App\Models
 */
class Perfil extends Model
{
	protected $table = 'perfis';
	public $timestamps = false;

	protected $fillable = [
		'nome',
		'descricao'
	];

	public function permissoes()
	{
		return $this->belongsToMany(Permissao::class, 'perfilpermissoes', 'idPerfil', 'idPermissao')
					->withPivot('id');
	}

	public function utilizadores()
	{
		return $this->hasMany(Utilizador::class, 'idPerfil');
	}
}
