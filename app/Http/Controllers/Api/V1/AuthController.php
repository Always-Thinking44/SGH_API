<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\LoginRequest;
use App\Models\Utilizador;
use App\Services\PasswordService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function __construct(
        private readonly PasswordService $passwordService
    ) {}

    /**
     * Autentica um utilizador e devolve o token Sanctum, perfil e permissões.
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $credenciais = $request->validated();

        $utilizador = Utilizador::with(['perfil.permissoes'])
            ->where('nomeUtilizador', $credenciais['nomeUtilizador'])
            ->first();

        if (
            ! $utilizador ||
            $utilizador->estado !== 'activa' ||
            ! $this->passwordService->verificar($credenciais['senha'], $utilizador->senhaHash)
        ) {
            return response()->json([
                'message' => 'Credenciais inválidas.',
            ], 401);
        }

        if ($this->passwordService->precisaRehash($utilizador->senhaHash)) {
            $utilizador->senhaHash = Hash::make($credenciais['senha']);
        }

        $utilizador->ultimoAcesso = now();
        $utilizador->save();

        $token = $utilizador->createToken('api-token')->plainTextToken;

        return response()->json([
            'token' => $token,
            ...$this->formatUserPayload($utilizador),
        ]);
    }

    /**
     * Termina a sessão apagando o token Sanctum actual.
     */
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()?->delete();

        return response()->json([
            'message' => 'Sessão terminada com sucesso.',
        ]);
    }

    /**
     * Devolve os dados do utilizador autenticado, o seu perfil e permissões.
     */
    public function me(Request $request): JsonResponse
    {
        $utilizador = $request->user()->loadMissing(['perfil.permissoes']);

        return response()->json($this->formatUserPayload($utilizador));
    }

    /**
     * @return array<string, mixed>
     */
    private function formatUserPayload(Utilizador $utilizador): array
    {
        $perfil = $utilizador->perfil;

        $permissoes = $perfil
            ? $perfil->permissoes
                ->map(fn ($permissao) => "{$permissao->recurso}.{$permissao->accao}")
                ->values()
                ->all()
            : [];

        return [
            'utilizador' => $utilizador->only([
                'id',
                'idColaborador',
                'idPaciente',
                'idPerfil',
                'nomeUtilizador',
                'estado',
                'dataCriacao',
                'ultimoAcesso',
            ]),
            'perfil' => $perfil?->only(['id', 'nome', 'descricao']),
            'permissoes' => $permissoes,
        ];
    }
}
