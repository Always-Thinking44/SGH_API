<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Utilizador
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
 * @property Colaborador|null $colaborador
 * @property Paciente|null $paciente
 * @property Perfil $perfil
 * @property Collection|Marcacao[] $marcacoes
 *
 * @package App\Models
 */
class Utilizador extends Model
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

	public function colaborador()
	{
		return $this->belongsTo(Colaborador::class, 'idColaborador');
	}

	public function paciente()
	{
		return $this->belongsTo(Paciente::class, 'idPaciente');
	}

	public function perfil()
	{
		return $this->belongsTo(Perfil::class, 'idPerfil');
	}

	public function marcacoes()
	{
		return $this->hasMany(Marcacao::class, 'idUtilizador');
	}
}
