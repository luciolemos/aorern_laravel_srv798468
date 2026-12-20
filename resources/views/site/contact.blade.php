<x-layouts.site title="Contato">
    <x-page-header title="Fale conosco" kicker="Contato" :crumbs="['Contato' => null]" lead="Dúvidas sobre filiação, eventos ou parcerias: escreva para a secretaria da AORE/RN." />

    <section class="container-site mt-12 grid gap-10 lg:grid-cols-[1.4fr_1fr]">
        <form method="post" action="{{ route('contact.store') }}" class="card grid gap-5 p-6 sm:grid-cols-2 sm:p-8">
            @csrf
            <div class="hidden" aria-hidden="true"><label>Não preencha <input name="website" tabindex="-1" autocomplete="off"></label></div>
            <div>
                <label class="form-label" for="name">Nome</label>
                <input class="form-input" id="name" name="name" value="{{ old('name') }}" required maxlength="160" autocomplete="name">
                @error('name')<p class="form-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="form-label" for="email">E-mail</label>
                <input class="form-input" id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email">
                @error('email')<p class="form-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="form-label" for="phone">Telefone <span class="font-normal text-stone-400">(opcional)</span></label>
                <input class="form-input" id="phone" name="phone" value="{{ old('phone') }}" data-mask="phone" inputmode="tel" autocomplete="tel" placeholder="(84) 99999-9999">
            </div>
            <div>
                <label class="form-label" for="subject">Assunto</label>
                <input class="form-input" id="subject" name="subject" value="{{ old('subject') }}" required maxlength="160">
                @error('subject')<p class="form-error">{{ $message }}</p>@enderror
            </div>
            <div class="sm:col-span-2">
                <label class="form-label" for="message">Mensagem</label>
                <textarea class="form-input" id="message" name="message" rows="6" required maxlength="5000">{{ old('message') }}</textarea>
                @error('message')<p class="form-error">{{ $message }}</p>@enderror
            </div>
            <label class="flex gap-3 text-sm text-stone-600 sm:col-span-2">
                <input type="checkbox" name="consent" value="1" required class="mt-0.5 size-4 rounded border-stone-300 text-olive-600" @checked(old('consent'))>
                <span>Autorizo a AORE/RN a usar meus dados para responder a esta mensagem, conforme a <a class="text-olive-700 underline" href="{{ route('privacy') }}" target="_blank">política de privacidade</a>.</span>
            </label>
            @error('consent')<p class="form-error sm:col-span-2">{{ $message }}</p>@enderror
            <div class="sm:col-span-2"><button class="btn-primary px-6 py-3">Enviar mensagem</button></div>
        </form>

        <aside class="space-y-4">
            @foreach ([
                ['heroicon-o-map-pin', 'Endereço', e(config('site.contact.address.0')).'<br>'.e(config('site.contact.address.1')), null],
                ['heroicon-o-envelope', 'E-mail', config('site.contact.email'), 'mailto:'.config('site.contact.email')],
                ['heroicon-o-chat-bubble-left-right', 'WhatsApp', config('site.contact.phone_display'), 'https://wa.me/'.config('site.contact.whatsapp').'?text='.rawurlencode(config('site.contact.whatsapp_message'))],
                ['heroicon-o-camera', 'Instagram', config('site.contact.instagram_handle'), config('site.contact.instagram')],
            ] as [$icon, $label, $value, $href])
                <div class="card flex gap-4 p-5">
                    <span class="flex size-11 shrink-0 items-center justify-center rounded-lg bg-olive-600 text-gold-300">@svg($icon, 'size-5')</span>
                    <div>
                        <p class="text-sm font-semibold text-stone-800">{{ $label }}</p>
                        @if ($href)
                            <a href="{{ $href }}" class="text-sm break-all text-olive-700 hover:underline" @if (str_starts_with($href, 'http')) target="_blank" rel="noopener" @endif>{{ $value }}</a>
                        @else
                            <p class="text-sm text-stone-600">{!! $value !!}</p>
                        @endif
                    </div>
                </div>
            @endforeach
        </aside>
    </section>
</x-layouts.site>
