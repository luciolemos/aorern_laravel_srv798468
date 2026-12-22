# Google Search Console

O Search Console mostra como o aorern.org aparece nas buscas do Google: por quais palavras as
pessoas chegam, quais páginas estão indexadas e se há algum erro. Não usa cookies nem coleta dado
dos visitantes, por isso não muda a Política de Privacidade.

## Situação

- Propriedade de **Domínio** `aorern.org` verificada em **22/12/2026**, pelo registro TXT
  `google-site-verification=...` no DNS da Hostinger. **Não apague esse registro**: o Google confere
  de tempos em tempos e a propriedade perde a verificação.
- `sitemap.xml` enviado em 22/12/2026.
- Vinculado ao Google Analytics (`docs/google-analytics.md`) em 22/12/2026.

## O que o site já faz sozinho

- **`https://aorern.org/sitemap.xml`**: lista das páginas públicas, gerada a cada acesso:
  - início, sobre, diretoria, turmas, notícias, galeria, filiação, contato, identidade visual;
  - páginas institucionais no ar e documentos oficiais;
  - cada **notícia publicada** e cada **álbum publicado com fotos** (com a data da última alteração);
  - privacidade e termos.

  Rascunhos, área do associado, carômetro, login e painel nunca entram.
  Código: `app/Http/Controllers/Site/SitemapController.php`.
- **`public/robots.txt`**: aponta o sitemap e pede aos buscadores que não visitem `/painel`,
  `/associado`, `/entrar` e a validação da carteirinha.
- O desenvolvimento (srv798468) tem `noindex` em todas as páginas e nunca é indexado.

## Verificar o domínio (uma vez)

Use uma conta Google da associação (a mesma que vai cuidar do site no futuro), não uma pessoal.

1. Abra [search.google.com/search-console](https://search.google.com/search-console) →
   **Adicionar propriedade** → escolha **Domínio** (não "Prefixo do URL") → digite `aorern.org`.
   O tipo Domínio cobre `www`, `http` e `https` de uma vez.
2. O Google mostra um registro **TXT** que começa com `google-site-verification=`. Copie.
3. No **hPanel da Hostinger** (confira que está na conta do aorern.org, `u586998430`):
   **Domínios** → `aorern.org` → **DNS / Nameservers** → **Adicionar registro**:
   - Tipo: **TXT**
   - Nome: `@`
   - Valor: o texto copiado
   - TTL: o padrão

   **Não apague** o TXT que já existe (`v=spf1 ...`): os dois convivem.
4. Volte ao Search Console e clique em **Verificar**. Costuma levar alguns minutos; às vezes
   algumas horas. Se falhar, espere e tente de novo.
5. Não apague o registro depois: o Google confere de tempos em tempos.

Para conferir se o registro já está público (num terminal): `dig +short TXT aorern.org`.

## Depois de verificado

1. **Sitemaps** (menu à esquerda) → em "Adicionar um sitemap", digite `sitemap.xml` → **Enviar**.
   O status deve ficar "Sucesso" e mostrar umas 35 páginas encontradas (o número cresce com as
   notícias e os álbuns).
2. **Inspeção de URL** (barra no topo) → `https://aorern.org/` → **Solicitar indexação**. Faça o
   mesmo com `/filiacao` e `/turmas`, as páginas que mais interessam aos novos associados.
3. **Usuários e permissões** (em Configurações): adicione quem mais da Diretoria precisa ver os
   relatórios.

## O que acompanhar

- **Desempenho**: cliques, impressões e as buscas que trazem visitas. Os dados aparecem dois ou
  três dias depois da verificação.
- **Páginas**: quais estão indexadas. "Excluída pela tag noindex" ou "Bloqueada pelo robots.txt"
  para `/painel`, `/associado` e `/entrar` é o esperado. Endereços do site antigo podem aparecer
  como "Não encontrada (404)" por algumas semanas até o Google esquecê-los.
- O Google avisa por e-mail quando encontra algum problema.

Notícias novas entram no sitemap sozinhas ao serem publicadas; não é preciso reenviar.
