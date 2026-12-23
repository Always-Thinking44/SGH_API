<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Seguro
 * 
 * @property int $id
 * @property string $nome
 * @property string|null $telefone
 * @property string|null $email
 * @property string|null $morada
 * 
 * @property Collection|Factura[] $facturas
 * @property Collection|Paciente[] $pacientes
 *
 * @package App\Models
 */
class Seguro extends Model
{
	protected $table = 'seguros';
	public $timestamps = false;

	protected $fillable = [
		'nome',
		'telefone',
		'email',
		'morada'
	];

	public function facturas()
	{
		return $this->hasMany(Factura::class, 'idSeguro');
	}

	public function pacientes()
	{
		return $this->belongsToMany(Paciente::class, 'pacienteseguros', 'idSeguro', 'idPaciente')
					->withPivot('id', 'numeroApolice', 'validade', 'titularidade');
	}
}
