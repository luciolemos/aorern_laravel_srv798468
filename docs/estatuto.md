# Estatuto Social e o sistema

Resumo do **Estatuto Social da AORE/RN** (aprovado em 05/08/2015 e registrado em 26/08/2016) no que afeta o site e o painel. O texto completo
está no sistema (Administração → Estatuto, transcrito do PDF registrado no 2º Ofício de Notas de Natal/RN,
nº 9854) e aparece em `/institucional/estatuto` depois de publicado. O PDF registrado pode ser publicado em
**Documentos oficiais** e ligado à versão.

## O que o sistema já segue

| Estatuto | No sistema |
|---|---|
| Anuidade de 1/10 do salário mínimo, sem centavos (Art. 46, f), com vencimento em 31/03 (Art. 11 e 18, d) | `App\Enums\AnnualFee`; valor em reais com `SITE_SALARIO_MINIMO` no `.env` |
| Anuidade facultativa para fundadores e honorários (Art. 9), isenta para alunos até Aspirante (Art. 10), obrigatória para os demais | `MemberCategory::annualFee()` |
| Votam fundadores e efetivos (Art. 23, § 2º, b), em dia com a anuidade (Art. 11 e 55, § 3º) | `MemberCategory::canVote()`; a adimplência vem com o financeiro |
| Ciência das regras no pedido de admissão (Art. 8, b) | Bloco **Anuidade** no formulário (`annual_fee_acknowledged_at`) |
| Afastamento e reingresso (Art. 14) | Situação **Licenciado/Desligado** e **Na situação atual desde** (`status_since`) |

## Controle financeiro (fase 2)

- **Pagamentos por associado e por ano** (`annual_fee_payments`): valor, data, forma e comprovante (Art. 50,
  a e d). O associado envia o comprovante pela área dele; a tesouraria confirma ou recusa com motivo, ou lança
  direto o que recebeu. Só o confirmado conta.
- **Situação calculada** (`App\Support\FeeSituation`): em dia, a vencer, **suspenso** (anuidade obrigatória
  vencida sem pagamento, Art. 18, d) e **afastado** (duas seguidas em aberto, Art. 18, e). O sistema não desliga
  ninguém: o afastamento fica marcado para a Diretoria decidir.
- **Voto** (`Member::canVote()`): fundadores, efetivos e beneméritos ativos e em dia. O filtro "Com direito a
  voto" da lista de associados dá a lista de adimplentes dos editais (Art. 25, V e Art. 57, c).
- **Carteirinha** suspensa na validação enquanto houver anuidade vencida (Art. 96), sem mostrar o motivo.
- **Relatório de arrecadação** por ano da anuidade (Associados → Arrecadação), com planilha CSV (prestação de contas, Art. 50). Na área do associado, o card **Prestação de contas** mostra os mesmos totais, sem nomes, e os documentos da pasta marcada como prestação de contas.
- **Lembrete por e-mail** 30 e 7 dias antes do vencimento (`anuidade:lembretes`, todo dia às 9h na produção).

## Decisões da Diretoria (23/12/2026)

- **Quem pode ser efetivo:** o Art. 8, b fala em ex-alunos de **NPOR e CPOR de todo o Brasil**. O
  formulário do site **continua aceitando só formados no NPOR do 16º BI Mtz** (declaração obrigatória).
- **Categorias:** só as do estatuto (Art. 8): fundadores, efetivos, honorários, beneméritos e alunos.
  **Provisório** e **Veterano** saíram da escolha; os cadastros antigos nelas recebem uma categoria do
  estatuto na próxima edição (o padrão novo é Efetivo).
- **Anuidade no sistema** começa em **2027** (vence em 31/03/2027); antes disso não há registro de pagamentos.
- **Pagamento:** o associado envia o comprovante pela área dele, e a tesouraria confere.
- **Efeito de suspenso e afastado:** aviso no painel e na área do associado, e carteirinha suspensa na
  validação. O afastamento não desliga o associado sozinho.
- **Ano de entrada** (o estatuto não trata): quem entra depois de 31/03 tem 30 dias para pagar a anuidade do ano.
- **Nome do CNOR:** o site mantém "Conselho Nacional de Oficiais **da Reserva**" (o estatuto usa
  "R/2 do Brasil"; a página do CNOR fala de troca de nome em 2015).

## Diferença mantida de propósito

- **Dados da carteira:** o Art. 96 lista filiação, nascimento, CPF, identidade civil e militar. A
  carteirinha digital mostra menos, de propósito (LGPD: ela é exibida a terceiros pelo QR code); ver
  o manual do administrador, seção 5.6.
