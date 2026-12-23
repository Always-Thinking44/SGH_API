<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class EpisodioUrgencia
 * 
 * @property int $id
 * @property int $idPaciente
 * @property Carbon $dataHoraChegada
 * @property string $queixaPrincipal
 * @property string $estado
 * @property Carbon|null $dataHoraSaida
 * @property string|null $destino
 * @property string|null $observacoes
 * 
 * @property Paciente $paciente
 * @property Collection|Consulta[] $consultas
 * @property Collection|Exame[] $exames
 * @property Collection|Internamento[] $internamentos
 * @property Collection|Triagem[] $triagens
 *
 * @package App\Models
 */
class EpisodioUrgencia extends Model
{
	protected $table = 'episodiosurgencia';
	public $timestamps = false;

	protected $casts = [
		'idPaciente' => 'int',
		'dataHoraChegada' => 'datetime',
		'dataHoraSaida' => 'datetime'
	];

	protected $fillable = [
		'idPaciente',
		'dataHoraChegada',
		'queixaPrincipal',
		'estado',
		'dataHoraSaida',
		'destino',
		'observacoes'
	];

	public function paciente()
	{
		return $this->belongsTo(Paciente::class, 'idPaciente');
	}

	public function consultas()
	{
		return $this->hasMany(Consulta::class, 'idEpisodio');
	}

	public function exames()
	{
		return $this->hasMany(Exame::class, 'idEpisodio');
	}

	public function internamentos()
	{
		return $this->hasMany(Internamento::class, 'idEpisodio');
	}

	public function triagens()
	{
		return $this->hasMany(Triagem::class, 'idEpisodio');
	}
}
