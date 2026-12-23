<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Utilizadore
 * 
 * @property int $id
 * @property int|null $idColaborador
 * @property int|null $idPaciente
 * @property int $idPerfil
 * @property string $nomeUtilizador
 * @property string $senhaHash
 * @property string $estado
 * @property Carbon $dataCriacao
 * @property Carbon|null $ultimoAcesso
 * 
 * @property Colaboradore|null $colaboradore
 * @property Paciente|null $paciente
 * @property Perfi $perfi
 * @property Collection|Marcaco[] $marcacos
 *
 * @package App\Models
 */
class Utilizadore extends Model
{
	protected $table = 'utilizadores';
	public $timestamps = false;

	protected $casts = [
		'idColaborador' => 'int',
		'idPaciente' => 'int',
		'idPerfil' => 'int',
		'dataCriacao' => 'datetime',
		'ultimoAcesso' => 'datetime'
	];

	protected $fillable = [
		'idColaborador',
		'idPaciente',
		'idPerfil',
		'nomeUtilizador',
		'senhaHash',
		'estado',
		'dataCriacao',
		'ultimoAcesso'
	];

	public function colaboradore()
	{
		return $this->belongsTo(Colaboradore::class, 'idColaborador');
	}

	public function paciente()
	{
		return $this->belongsTo(Paciente::class, 'idPaciente');
	}

	public function perfi()
	{
		return $this->belongsTo(Perfi::class, 'idPerfil');
	}

	public function marcacos()
	{
		return $this->hasMany(Marcaco::class, 'idUtilizador');
	}
}
