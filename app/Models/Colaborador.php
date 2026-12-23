<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Colaborador
 * 
 * @property int $id
 * @property int $idDepartamento
 * @property string $nome
 * @property string $numeroBI
 * @property Carbon $dataNascimento
 * @property string $sexo
 * @property string|null $telefone
 * @property string|null $email
 * @property string|null $morada
 * @property Carbon $dataAdmissao
 * @property string $estado
 * 
 * @property Departamento $departamento
 * @property Collection|Amostra[] $amostras
 * @property Collection|Ausencia[] $ausencias
 * @property Enfermeiro|null $enfermeiro
 * @property Collection|Escala[] $escalas
 * @property Funcionario|null $funcionario
 * @property Medico|null $medico
 * @property Collection|MovimentoStock[] $movimentosStock
 * @property Collection|ResultadoExame[] $resultadosExame
 * @property Utilizador|null $utilizador
 * @property Collection|Venda[] $vendas
 *
 * @package App\Models
 */
class Colaborador extends Model
{
	protected $table = 'colaboradores';
	public $timestamps = false;

	protected $casts = [
		'idDepartamento' => 'int',
		'dataNascimento' => 'datetime',
		'dataAdmissao' => 'datetime'
	];

	protected $fillable = [
		'idDepartamento',
		'nome',
		'numeroBI',
		'dataNascimento',
		'sexo',
		'telefone',
		'email',
		'morada',
		'dataAdmissao',
		'estado'
	];

	public function departamento()
	{
		return $this->belongsTo(Departamento::class, 'idDepartamento');
	}

	public function amostras()
	{
		return $this->hasMany(Amostra::class, 'idColaborador');
	}

	public function ausencias()
	{
		return $this->hasMany(Ausencia::class, 'idColaborador');
	}

	public function enfermeiro()
	{
		return $this->hasOne(Enfermeiro::class, 'idColaborador');
	}

	public function escalas()
	{
		return $this->hasMany(Escala::class, 'idColaborador');
	}

	public function funcionario()
	{
		return $this->hasOne(Funcionario::class, 'idColaborador');
	}

	public function medico()
	{
		return $this->hasOne(Medico::class, 'idColaborador');
	}

	public function movimentosStock()
	{
		return $this->hasMany(MovimentoStock::class, 'idColaborador');
	}

	public function resultadosExame()
	{
		return $this->hasMany(ResultadoExame::class, 'idColaborador');
	}

	public function utilizador()
	{
		return $this->hasOne(Utilizador::class, 'idColaborador');
	}

	public function vendas()
	{
		return $this->hasMany(Venda::class, 'idColaborador');
	}
}
