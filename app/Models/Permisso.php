<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Permisso
 * 
 * @property int $id
 * @property string $recurso
 * @property string $accao
 * @property string|null $descricao
 * 
 * @property Collection|Perfi[] $perfis
 *
 * @package App\Models
 */
class Permisso extends Model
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
		return $this->belongsToMany(Perfi::class, 'perfilpermissoes', 'idPermissao', 'idPerfil')
					->withPivot('id');
	}
}
