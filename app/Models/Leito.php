<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Leito
 * 
 * @property int $id
 * @property int $idQuarto
 * @property string $numero
 * @property string $tipo
 * @property string $estado
 * 
 * @property Quarto $quarto
 * @property Collection|Internamento[] $internamentos
 *
 * @package App\Models
 */
class Leito extends Model
{
	protected $table = 'leitos';
	public $timestamps = false;

	protected $casts = [
		'idQuarto' => 'int'
	];

	protected $fillable = [
		'idQuarto',
		'numero',
		'tipo',
		'estado'
	];

	public function quarto()
	{
		return $this->belongsTo(Quarto::class, 'idQuarto');
	}

	public function internamentos()
	{
		return $this->hasMany(Internamento::class, 'idLeito');
	}
}
