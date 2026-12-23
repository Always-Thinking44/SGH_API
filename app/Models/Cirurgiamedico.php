<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Cirurgiamedico
 * 
 * @property int $id
 * @property int $idCirurgia
 * @property int $idMedico
 * @property string $funcao
 * 
 * @property Cirurgia $cirurgia
 * @property Medico $medico
 *
 * @package App\Models
 */
class Cirurgiamedico extends Model
{
	protected $table = 'cirurgiamedicos';
	public $timestamps = false;

	protected $casts = [
		'idCirurgia' => 'int',
		'idMedico' => 'int'
	];

	protected $fillable = [
		'idCirurgia',
		'idMedico',
		'funcao'
	];

	public function cirurgia()
	{
		return $this->belongsTo(Cirurgia::class, 'idCirurgia');
	}

	public function medico()
	{
		return $this->belongsTo(Medico::class, 'idMedico');
	}
}
