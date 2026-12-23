<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Prescricaomedicamento
 * 
 * @property int $id
 * @property int $idPrescricao
 * @property int $idMedicamento
 * @property string $dosagem
 * @property string $frequencia
 * @property string $duracao
 * @property int $quantidade
 * 
 * @property Medicamento $medicamento
 * @property Prescrico $prescrico
 *
 * @package App\Models
 */
class Prescricaomedicamento extends Model
{
	protected $table = 'prescricaomedicamentos';
	public $timestamps = false;

	protected $casts = [
		'idPrescricao' => 'int',
		'idMedicamento' => 'int',
		'quantidade' => 'int'
	];

	protected $fillable = [
		'idPrescricao',
		'idMedicamento',
		'dosagem',
		'frequencia',
		'duracao',
		'quantidade'
	];

	public function medicamento()
	{
		return $this->belongsTo(Medicamento::class, 'idMedicamento');
	}

	public function prescrico()
	{
		return $this->belongsTo(Prescrico::class, 'idPrescricao');
	}
}
