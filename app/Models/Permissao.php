<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Permissao
 * 
 * @property int $id
 * @property string $recurso
 * @property string $accao
 * @property string|null $descricao
 * 
 * @property Collection|Perfil[] $perfis
 *
 * @package App\Models
 */
class Permissao extends Model
{
	protected $table = 'permissoes';
	public $timestamps = false;

	protected $fillable = [
		'recurso',
		'accao',
		'descricao'
	];

	public function perfis()
	{
		return $this->belongsToMany(Perfil::class, 'perfilpermissoes', 'idPermissao', 'idPerfil')
					->withPivot('id');
	}
}
