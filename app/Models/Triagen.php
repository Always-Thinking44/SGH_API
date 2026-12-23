<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Triagen
 * 
 * @property int $id
 * @property int $idEpisodio
 * @property int $idEnfermeiro
 * @property Carbon $dataHora
 * @property string $nivelPrioridade
 * @property string|null $tensaoArterial
 * @property float|null $temperatura
 * @property int|null $frequenciaCardiaca
 * @property int|null $frequenciaRespiratoria
 * @property int|null $saturacaoOxigenio
 * @property int|null $escalaDor
 * @property string|null $observacoes
 * 
 * @property Enfermeiro $enfermeiro
 * @property Episodiosurgencium $episodiosurgencium
 *
 * @package App\Models
 */
class Triagen extends Model
{
	protected $table = 'triagens';
	public $timestamps = false;

	protected $casts = [
		'idEpisodio' => 'int',
		'idEnfermeiro' => 'int',
		'dataHora' => 'datetime',
		'temperatura' => 'float',
		'frequenciaCardiaca' => 'int',
		'frequenciaRespiratoria' => 'int',
		'saturacaoOxigenio' => 'int',
		'escalaDor' => 'int'
	];

	protected $fillable = [
		'idEpisodio',
		'idEnfermeiro',
		'dataHora',
		'nivelPrioridade',
		'tensaoArterial',
		'temperatura',
		'frequenciaCardiaca',
		'frequenciaRespiratoria',
		'saturacaoOxigenio',
		'escalaDor',
		'observacoes'
	];

	public function enfermeiro()
	{
		return $this->belongsTo(Enfermeiro::class, 'idEnfermeiro');
	}

	public function episodiosurgencium()
	{
		return $this->belongsTo(Episodiosurgencium::class, 'idEpisodio');
	}
}
