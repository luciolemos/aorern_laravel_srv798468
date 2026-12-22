<?php

namespace App\Http\Requests;

use App\Models\Member;
use App\Models\MembershipApplication;
use App\Models\User;
use App\Support\Address;
use App\Support\Cpf;
use App\Support\Phone;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;
use Illuminate\Validation\Rules\Password;

class StoreMembershipApplicationRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge([
            'cpf' => Cpf::digits($this->input('cpf')),
            'phone' => Phone::national($this->input('phone')),
            'email' => mb_strtolower(trim((string) $this->input('email'))),
            'postal_code' => Address::cepDigits($this->input('postal_code')),
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:160'],
            'email' => ['required', 'email', 'max:160',
                function (string $attribute, mixed $value, Closure $fail) {
                    if (User::where('email', $value)->exists()) {
                        $fail('Já existe uma conta com este e-mail. Entre na área do associado ou fale com a secretaria.');
                    }
                }],
            'password' => ['required', 'confirmed', Password::defaults()],
            'cpf' => ['required', 'digits:11',
                function (string $attribute, mixed $value, Closure $fail) {
                    if (! Cpf::isValid($value)) {
                        $fail('CPF inválido.');
                    } elseif (MembershipApplication::open()->where('cpf', $value)->exists()) {
                        $fail('Já há um pedido em análise para este CPF. Acompanhe em "Acompanhar filiação".');
                    } elseif (Member::where('cpf', $value)->whereNotNull('user_id')->exists()) {
                        $fail('Este CPF já é de um associado com acesso. Entre na área do associado.');
                    }
                }],
            'rg' => ['required', 'string', 'max:40'],
            'birth_date' => ['required', 'date', 'before:-17 years', 'after:1900-01-01'],
            'phone' => ['required', 'digits_between:10,11'],
            'birth_state' => ['required', Rule::in(config('site.states'))],
            'birth_city' => ['required', 'string', 'max:120'],
            // Endereço: facultativo.
            'postal_code' => ['nullable', 'digits:8'],
            'street' => ['nullable', 'string', 'max:160'],
            'address_number' => ['nullable', 'string', 'max:20'],
            'address_complement' => ['nullable', 'string', 'max:80'],
            'district' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', Rule::in(config('site.states')), 'required_with:city'],
            'city' => ['nullable', 'string', 'max:120'],
            'mother_name' => ['nullable', 'string', 'max:160'],
            'father_name' => ['nullable', 'string', 'max:160'],
            'npor_year' => ['required', 'integer', 'between:1940,'.date('Y')],
            'npor_class' => ['nullable', 'string', 'max:80'],
            // Só dígitos: forma a matrícula (ano do NPOR + número de aluno, ex.: 2010-10).
            'military_number' => ['required', 'regex:/^\d{1,3}$/'],
            'war_name' => ['required', 'string', 'max:60'],
            'rank' => ['required', Rule::in(config('site.ranks'))],
            'branch' => ['required', Rule::in(config('site.branches'))],
            'military_situation' => ['required', Rule::in(config('site.military_situations'))],
            'photo' => ['required', File::image()->types(['jpg', 'jpeg', 'png', 'webp'])->max(4 * 1024)],
            'npor_proof' => ['required', 'array', 'min:1', 'max:4'],
            'npor_proof.*' => [File::types(['pdf', 'jpg', 'jpeg', 'png', 'webp'])->max(8 * 1024)],
            'identity' => ['nullable', 'array', 'max:2'],
            'identity.*' => [File::types(['pdf', 'jpg', 'jpeg', 'png', 'webp'])->max(8 * 1024)],
            'applicant_notes' => ['nullable', 'string', 'max:2000'],
            'npor_16bi' => ['accepted'],
            'annual_fee' => ['accepted'],
            'terms' => ['accepted'],
            'website' => ['prohibited'], // campo-isca para robôs
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nome completo', 'password' => 'senha', 'rg' => 'RG',
            'birth_date' => 'data de nascimento', 'phone' => 'telefone', 'birth_state' => 'UF de nascimento', 'birth_city' => 'cidade de nascimento', 'state' => 'UF', 'city' => 'cidade', 'postal_code' => 'CEP', 'street' => 'logradouro', 'address_number' => 'número', 'address_complement' => 'complemento', 'district' => 'bairro',
            'npor_year' => 'ano do NPOR', 'military_number' => 'número', 'war_name' => 'nome de guerra',
            'rank' => 'posto/graduação', 'branch' => 'arma/quadro/serviço', 'photo' => 'foto',
            'npor_proof' => 'comprovante de conclusão do NPOR', 'npor_proof.*' => 'comprovante de conclusão do NPOR', 'identity' => 'documento de identidade', 'identity.*' => 'documento de identidade', 'terms' => 'termo de adesão', 'npor_16bi' => 'declaração de formação no NPOR do 16º BI Mtz',
        ];
    }

    public function messages(): array
    {
        return [
            'birth_date.before' => 'Confira a data de nascimento.',
            'military_number.regex' => 'Informe só o número de aluno, com até 3 dígitos (ex.: 10).',
            'annual_fee.accepted' => 'Confirme que está ciente da anuidade.',
            'npor_proof.required' => 'Envie o comprovante de conclusão do NPOR: Certificado de Declaração de Aspirante a Oficial, diploma do NPOR ou Certidão de Situação Militar.',
        ];
    }
}
