<?php

namespace App\Services;

use Illuminate\Support\Facades\Hash;

class PasswordService
{
    private const LEGACY_PREFIX = '$sha256$medisolve$';

    /**
     * Verifica se a password em texto simples corresponde ao hash armazenado.
     */
    public function verificar(string $password, string $hash): bool
    {
        if ($this->precisaRehash($hash)) {
            $expectedHex = substr($hash, strlen(self::LEGACY_PREFIX));
            // TODO: confirmar variante exacta (sha256(pass) vs sha256('medisolve'.$pass) vs sha256($pass.'medisolve')) com password de teste.
            $computedHex = hash('sha256', $password);

            return hash_equals($expectedHex, $computedHex);
        }

        return Hash::check($password, $hash);
    }

    /**
     * Indica se o hash usa o formato legado e deve ser migrado para bcrypt.
     */
    public function precisaRehash(string $hash): bool
    {
        return str_starts_with($hash, self::LEGACY_PREFIX);
    }
}
