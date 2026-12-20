<?php

namespace App\Support;

use Illuminate\Support\Facades\Http;
use Throwable;

/** Endereço do associado ou do pedido de filiação: CEP e linha única para exibir. */
class Address
{
    /** Campos do endereço, na ordem do formulário. */
    public const FIELDS = ['postal_code', 'street', 'address_number', 'address_complement', 'district', 'state', 'city'];

    /** "59.000-000", "59000000" ou " 59000-000 " → "59000000". */
    public static function cepDigits(?string $value): ?string
    {
        $digits = preg_replace('/\D/', '', (string) $value);

        return $digits === '' ? null : $digits;
    }

    /** "59000000" → "59000-000". */
    public static function formatCep(?string $value): ?string
    {
        $digits = self::cepDigits($value);

        return $digits && strlen($digits) === 8 ? substr($digits, 0, 5).'-'.substr($digits, 5) : $digits;
    }

    /**
     * Consulta o ViaCEP. Devolve street, district, city e state, ou null se o CEP não existir
     * ou o serviço não responder (aí a pessoa preenche à mão).
     *
     * @return array{street: ?string, district: ?string, city: ?string, state: ?string}|null
     */
    public static function lookup(?string $cep): ?array
    {
        $cep = self::cepDigits($cep);
        if (! $cep || strlen($cep) !== 8) {
            return null;
        }

        try {
            $data = Http::timeout(5)->acceptJson()->get("https://viacep.com.br/ws/{$cep}/json/")->throw()->json();
        } catch (Throwable) {
            return null;
        }

        if (! is_array($data) || ! empty($data['erro'])) {
            return null;
        }

        return [
            'street' => $data['logradouro'] ?: null,
            'district' => $data['bairro'] ?: null,
            'city' => $data['localidade'] ?: null,
            'state' => $data['uf'] ?: null,
        ];
    }

    /** "Rua X, 10, ap. 2 · Bairro · Natal/RN · CEP 59000-000", ou null se não houver nada. */
    public static function line(object $record): ?string
    {
        $street = collect([$record->street, $record->address_number, $record->address_complement])->filter()->implode(', ');
        $city = collect([$record->city, $record->state])->filter()->implode('/');
        $cep = self::formatCep($record->postal_code);

        return collect([$street, $record->district, $city, $cep ? 'CEP '.$cep : null])->filter()->implode(' · ') ?: null;
    }
}
