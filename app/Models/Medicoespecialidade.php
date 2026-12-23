<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Medicoespecialidade
 * 
 * @property int $id
 * @property int $idMedico
 * @property int $idEspecialidade
 * @property Carbon $dataInicio
 * 
 * @property Especialidade $especialidade
 * @property Medico $medico
 *
 * @package App\Models
 */
class Medicoespecialidade extends Model
{
	protected $table = 'medicoespecialidades';
	public $timestamps = false;

	protected $casts = [
		'idMedico' => 'int',
		'idEspecialidade' => 'int',
		'dataInicio' => 'datetime'
	];

	protected $fillable = [
		'idMedico',
		'idEspecialidade',
		'dataInicio'
	];

	public function especialidade()
	{
		return $this->belongsTo(Especialidade::class, 'idEspecialidade');
	}

	public function medico()
	{
		return $this->belongsTo(Medico::class, 'idMedico');
	}
}
