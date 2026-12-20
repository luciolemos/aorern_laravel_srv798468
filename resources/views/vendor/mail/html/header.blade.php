@props(['url'])
{{-- Marca horizontal completa (versão positiva do kit) à esquerda, alinhada ao cartão, na largura do conteúdo.
     PNG, não SVG: o Gmail e outros programas de e-mail não mostram SVG.
     A versão branca (aorern-email-cabecalho.png) fica no servidor: e-mails antigos, com a faixa verde, ainda a usam. --}}
<tr>
<td class="header">
<table class="header-inner" align="center" width="570" cellpadding="0" cellspacing="0" role="presentation">
<tr>
<td align="left">
<a href="{{ $url }}" style="display: inline-block;">
<img src="{{ asset('images/brand/email/aorern-email-cabecalho-positivo.png') }}" width="241" height="58" alt="AORE/RN · Associação dos Oficiais da Reserva do Exército · Rio Grande do Norte" class="brand-logo">
</a>
</td>
</tr>
</table>
</td>
</tr>
