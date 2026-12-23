<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Departamento
 * 
 * @property int $id
 * @property string $nome
 * @property string|null $descricao
 * @property string|null $localizacao
 * @property string|null $telefone
 * 
 * @property Collection|Colaboradore[] $colaboradores
 * @property Collection|Escala[] $escalas
 * @property Collection|Quarto[] $quartos
 * @property Collection|Salascirurgium[] $salascirurgia
 *
 * @package App\Models
 */
class Departamento extends Model
{
	protected $table = 'departamentos';
	public $timestamps = false;

	protected $fillable = [
		'nome',
		'descricao',
		'localizacao',
		'telefone'
	];

	public function colaboradores()
	{
		return $this->hasMany(Colaboradore::class, 'idDepartamento');
	}

	public function escalas()
	{
		return $this->hasMany(Escala::class, 'idDepartamento');
	}

	public function quartos()
	{
		return $this->hasMany(Quarto::class, 'idDepartamento');
	}

	public function salascirurgia()
	{
		return $this->hasMany(Salascirurgium::class, 'idDepartamento');
	}
}
