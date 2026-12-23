<?php

namespace App\Console\Commands;

use App\Models\Utilizador;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class RedefinirSenhaUtilizador extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'utilizador:redefinir-senha {nomeUtilizador}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Redefine a senha de um utilizador e activa a sua conta';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $nomeUtilizador = (string) $this->argument('nomeUtilizador');

        $utilizador = Utilizador::where('nomeUtilizador', $nomeUtilizador)->first();

        if (! $utilizador) {
            $this->error("Utilizador '{$nomeUtilizador}' não encontrado.");

            return self::FAILURE;
        }

        $senha = $this->secret('Nova senha');

        if (! is_string($senha) || $senha === '') {
            $this->error('A senha não pode estar vazia.');

            return self::FAILURE;
        }

        $utilizador->senhaHash = Hash::make($senha);
        $utilizador->estado = 'activa';
        $utilizador->save();

        $this->info("Senha redefinida e conta activada para '{$utilizador->nomeUtilizador}'.");

        return self::SUCCESS;
    }
}
