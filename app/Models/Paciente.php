<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Paciente
 * 
 * @property int $id
 * @property string $nome
 * @property Carbon $dataNascimento
 * @property string $sexo
 * @property string $numeroBI
 * @property string|null $telefone
 * @property string|null $email
 * @property string|null $morada
 * @property Carbon $dataRegisto
 * @property string|null $grupoSanguineo
 * @property string|null $alergias
 * @property string|null $estadoCivil
 * 
 * @property Collection|AdministracaoMedicamento[] $administracoesMedicamento
 * @property Collection|Cirurgia[] $cirurgias
 * @property Collection|Consulta[] $consultas
 * @property Collection|Diagnostico[] $diagnosticos
 * @property Collection|EpisodioUrgencia[] $episodiosUrgencia
 * @property Collection|Exame[] $exames
 * @property Collection|Factura[] $facturas
 * @property Collection|Internamento[] $internamentos
 * @property Collection|Marcacao[] $marcacoes
 * @property Collection|Seguro[] $seguros
 * @property Collection|Prescricao[] $prescricoes
 * @property Utilizador|null $utilizador
 * @property Collection|Venda[] $vendas
 *
 * @package App\Models
 */
class Paciente extends Model
{
	protected $table = 'pacientes';
	public $timestamps = false;

	protected $casts = [
		'dataNascimento' => 'datetime',
		'dataRegisto' => 'datetime'
	];

	protected $fillable = [
		'nome',
		'dataNascimento',
		'sexo',
		'numeroBI',
		'telefone',
		'email',
		'morada',
		'dataRegisto',
		'grupoSanguineo',
		'alergias',
		'estadoCivil'
	];

	public function administracoesMedicamento()
	{
		return $this->hasMany(AdministracaoMedicamento::class, 'idPaciente');
	}

	public function cirurgias()
	{
		return $this->hasMany(Cirurgia::class, 'idPaciente');
	}

	public function consultas()
	{
		return $this->hasMany(Consulta::class, 'idPaciente');
	}

	public function diagnosticos()
	{
		return $this->hasMany(Diagnostico::class, 'idPaciente');
	}

	public function episodiosUrgencia()
	{
		return $this->hasMany(EpisodioUrgencia::class, 'idPaciente');
	}

	public function exames()
	{
		return $this->hasMany(Exame::class, 'idPaciente');
	}

	public function facturas()
	{
		return $this->hasMany(Factura::class, 'idPaciente');
	}

	public function internamentos()
	{
		return $this->hasMany(Internamento::class, 'idPaciente');
	}

	public function marcacoes()
	{
		return $this->hasMany(Marcacao::class, 'idPaciente');
	}

	public function seguros()
	{
		return $this->belongsToMany(Seguro::class, 'pacienteseguros', 'idPaciente', 'idSeguro')
					->withPivot('id', 'numeroApolice', 'validade', 'titularidade');
	}

	public function prescricoes()
	{
		return $this->hasMany(Prescricao::class, 'idPaciente');
	}

	public function utilizador()
	{
		return $this->hasOne(Utilizador::class, 'idPaciente');
	}

	public function vendas()
	{
		return $this->hasMany(Venda::class, 'idPaciente');
	}
}
