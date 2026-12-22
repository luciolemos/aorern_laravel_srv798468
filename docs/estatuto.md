# Estatuto Social e o sistema

Resumo do **Estatuto Social da AORE/RN** (aprovado em 05/08/2015 e registrado em 26/08/2016) no que afeta o site e o painel. O PDF fica com a Diretoria; pode ser
publicado em **Documentos oficiais** pelo painel.

## O que o sistema já segue

| Estatuto | No sistema |
|---|---|
| Anuidade de 1/10 do salário mínimo, sem centavos (Art. 46, f), com vencimento em 31/03 (Art. 11 e 18, d) | `App\Enums\AnnualFee`; valor em reais com `SITE_SALARIO_MINIMO` no `.env` |
| Anuidade facultativa para fundadores e honorários (Art. 9), isenta para alunos até Aspirante (Art. 10), obrigatória para os demais | `MemberCategory::annualFee()` |
| Votam fundadores e efetivos (Art. 23, § 2º, b), em dia com a anuidade (Art. 11 e 55, § 3º) | `MemberCategory::canVote()`; a adimplência vem com o financeiro |
| Ciência das regras no pedido de admissão (Art. 8, b) | Bloco **Anuidade** no formulário (`annual_fee_acknowledged_at`) |
| Afastamento e reingresso (Art. 14) | Situação **Licenciado/Desligado** e **Na situação atual desde** (`status_since`) |

## Para o controle financeiro (fase 2)

- Registro de **anuidades por associado e por ano social** (1/1 a 31/12, Art. 3): valor, data do
  pagamento e comprovante (Art. 50, a e d: o Diretor Financeiro passa recibos e controla as anuidades).
- Situação calculada a cada ano: **em dia**, **suspenso** (anuidade obrigatória não paga até 31/03,
  Art. 18, d: não participa de atividades) e **afastado** (duas seguidas em aberto, Art. 18, e: volta
  por novo cadastro, pagando duas anuidades).
- **Lista de adimplentes** para os editais de assembleia e eleição (Art. 25, V e Art. 57, c) e para
  o quórum (Art. 27).
- **Carteira de identificação** com validade indeterminada **enquanto em dia** (Art. 96). Hoje a
  carteirinha tem data de validade escolhida pela secretaria; com o financeiro, a validade pode
  acompanhar a anuidade paga.

## Divergências que dependem da Diretoria

- **Quem pode ser efetivo:** o Art. 8, b fala em ex-alunos de **NPOR e CPOR de todo o Brasil**. O
  formulário do site aceita só formados no **NPOR do 16º BI Mtz** (declaração obrigatória).
- **Categorias:** o estatuto prevê fundadores, efetivos, honorários, beneméritos e alunos (Art. 8).
  O sistema também tem **Provisório** e **Veterano**, que seguem a regra dos efetivos.
- **Nome do CNOR:** o estatuto usa "Conselho Nacional de Oficiais **R/2 do Brasil**"; o site usa
  "Conselho Nacional de Oficiais **da Reserva**" (a página do CNOR fala de troca de nome em 2015).
- **Dados da carteira:** o Art. 96 lista filiação, nascimento, CPF, identidade civil e militar. A
  carteirinha digital mostra menos, de propósito (LGPD: ela é exibida a terceiros pelo QR code); ver
  o manual do administrador, seção 5.6.
