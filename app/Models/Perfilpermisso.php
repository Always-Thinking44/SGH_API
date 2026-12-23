<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Perfilpermisso
 * 
 * @property int $id
 * @property int $idPerfil
 * @property int $idPermissao
 * 
 * @property Perfi $perfi
 * @property Permisso $permisso
 *
 * @package App\Models
 */
class Perfilpermisso extends Model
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

	public function perfi()
	{
		return $this->belongsTo(Perfi::class, 'idPerfil');
	}

	public function permisso()
	{
		return $this->belongsTo(Permisso::class, 'idPermissao');
	}
}
