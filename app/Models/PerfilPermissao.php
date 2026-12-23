<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class PerfilPermissao
 * 
 * @property int $id
 * @property int $idPerfil
 * @property int $idPermissao
 * 
 * @property Perfil $perfil
 * @property Permissao $permissao
 *
 * @package App\Models
 */
class PerfilPermissao extends Model
{
	protected $table = 'perfilpermissoes';
	public $timestamps = false;

	protected $casts = [
		'idPerfil' => 'int',
		'idPermissao' => 'int'
	];

	protected $fillable = [
		'idPerfil',
		'idPermissao'
	];

	public function perfil()
	{
		return $this->belongsTo(Perfil::class, 'idPerfil');
	}

	public function permissao()
	{
		return $this->belongsTo(Permissao::class, 'idPermissao');
	}
}
