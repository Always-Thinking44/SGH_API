<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class PrescricaoMedicamento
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
 * @property Prescricao $prescricao
 *
 * @package App\Models
 */
class PrescricaoMedicamento extends Model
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

	public function prescricao()
	{
		return $this->belongsTo(Prescricao::class, 'idPrescricao');
	}
}
