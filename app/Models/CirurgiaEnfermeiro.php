<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CirurgiaEnfermeiro
 * 
 * @property int $id
 * @property int $idCirurgia
 * @property int $idEnfermeiro
 * @property string $funcao
 * 
 * @property Cirurgia $cirurgia
 * @property Enfermeiro $enfermeiro
 *
 * @package App\Models
 */
class CirurgiaEnfermeiro extends Model
{
	protected $table = 'cirurgiaenfermeiros';
	public $timestamps = false;

	protected $casts = [
		'idCirurgia' => 'int',
		'idEnfermeiro' => 'int'
	];

	protected $fillable = [
		'idCirurgia',
		'idEnfermeiro',
		'funcao'
	];

	public function cirurgia()
	{
		return $this->belongsTo(Cirurgia::class, 'idCirurgia');
	}

	public function enfermeiro()
	{
		return $this->belongsTo(Enfermeiro::class, 'idEnfermeiro');
	}
}
