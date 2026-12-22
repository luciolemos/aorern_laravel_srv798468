# Perfil da Empresa no Google

O Perfil da Empresa é o quadro que aparece ao lado da busca ("AORE/RN", "associação oficiais da reserva
Natal") e no Google Maps, com telefone, WhatsApp, site, horário, fotos e avaliações.

**Kit pronto em `https://aorern.org/identidade-visual#perfil-google`:** capa, logo e todos os textos abaixo
com botão **Copiar**. Os textos ficam em `resources/views/site/_google-profile.blade.php`; se mudar algo
aqui, mude lá também.

## Decisões

- **Sem endereço** (perfil de área de atendimento): a sede fica dentro do 16º BI Mtz, que não recebe
  visitas sem aviso, e o Google pediria um vídeo no local para verificar. O contato vai para o WhatsApp,
  o telefone e o site.
- **Horário:** segunda a sexta, das 8h às 17h (atendimento da secretaria pelo WhatsApp).
- **Área de atendimento:** Natal e Rio Grande do Norte.

## Textos

| Campo | Valor |
|---|---|
| Nome | `AORE/RN - Associação dos Oficiais da Reserva do Exército do Rio Grande do Norte` |
| Categoria principal | Organização sem fins lucrativos |
| Categorias adicionais | Associação ou organização; Organização de veteranos |
| Site | `https://aorern.org/?utm_source=google&utm_medium=perfil-empresa` |
| WhatsApp (Chat) | `https://wa.me/5584999031906?text=Ol%C3%A1%21%20Vi%20a%20AORE%2FRN%20no%20Google%20e%20gostaria%20de%20mais%20informa%C3%A7%C3%B5es.` |
| Telefone | +55 84 99903-1906 |
| Horário | Segunda a sexta, das 8h às 17h |
| Área de atendimento | Natal; Rio Grande do Norte |

As categorias têm de ser escolhidas na lista do Google: digite o começo e escolha a mais próxima, se o
nome exato não aparecer. O número do WhatsApp e do telefone vem de `SITE_WHATSAPP` e
`SITE_PHONE_DISPLAY`: na página do kit, sempre o da produção.

**Descrição** (673 de 750 caracteres; o Google não aceita links nela):

> A AORE/RN, Associação dos Oficiais da Reserva do Exército do Rio Grande do Norte, congrega os oficiais
> R/2 formados pelo NPOR do 16º Batalhão de Infantaria Motorizado, em Natal. Fundada em 10 de dezembro
> de 1993 e filiada ao Conselho Nacional de Oficiais da Reserva (CNOR), é uma entidade civil sem fins
> lucrativos que preserva as tradições militares, fortalece a camaradagem entre as turmas do NPOR e
> promove a valorização cívica dos oficiais da reserva. Pelo portal, o oficial formado no NPOR pede a
> filiação e acompanha o pedido; o associado tem carteirinha digital, o carômetro da turma e as notícias
> da associação. Atendimento pela secretaria, no WhatsApp e no e-mail.

**Serviços** (um por item):

- Filiação de oficiais R/2 formados no NPOR do 16º BI Mtz
- Carteirinha digital do associado
- Encontros e solenidades das turmas do NPOR
- Preservação da memória e das tradições militares

## Passo a passo

1. Em [business.google.com](https://business.google.com), com a **conta Google da associação** (a
   mesma do Search Console e do Analytics), clique em **Adicionar empresa** e use o **Nome** acima. Não
   acrescente palavras ao nome (como "Natal" ou "oficiais R/2"): o Google suspende perfis assim.
2. Categoria: **Organização sem fins lucrativos**.
3. "Quer adicionar um local que os clientes podem visitar?" → **Não**. Em seguida, a **área de
   atendimento**: Natal e Rio Grande do Norte.
4. Telefone e site (o endereço com `utm_source`). Conclua a criação.
5. **Verificação:** o Google escolhe o método (vídeo, telefone, e-mail ou cartão). Sem endereço, costuma
   ser vídeo mostrando a identidade da associação e a pessoa responsável, ou telefone. Até verificar, o
   perfil não aparece.
6. Em **Editar perfil**:
   - **Sobre:** a descrição; data de abertura **10/12/1993**;
   - **Contato:** telefone, site e, em **Chat**/**WhatsApp**, o link de conversa;
   - **Horário:** segunda a sexta, 8h–17h;
   - **Categorias adicionais**.
7. **Serviços:** um serviço por linha da lista acima (serviço personalizado).
8. **Fotos:**
   - **Logo:** `aorern-avatar-monograma-1080px.png` (o ícone "A" com cantoneiras; o Google recorta em
     círculo);
   - **Capa:** `aorern-capa-google-2048x1152.jpg`;
   - **fotos reais** de encontros e solenidades, da Galeria do site, sem rostos de quem não autorizou e
     sem símbolos oficiais em destaque. Uma foto pode ficar "em análise" por alguns dias.
9. Depois de verificado: **Pedir avaliações** → copie o link e mande no grupo das turmas. Avaliações
   ajudam o perfil a aparecer.

## Acompanhar

- No próprio perfil, **Desempenho**: buscas, visualizações e cliques em ligar, site e chat. Cliques no
  WhatsApp do perfil não passam pelo site, por isso não aparecem no Google Analytics.
- No Google Analytics, as visitas vindas do botão "Site" aparecem como `google / perfil-empresa`.
- Responda às avaliações em nome da AORE/RN, com o tom de voz de `docs/identidade-visual.md`.
