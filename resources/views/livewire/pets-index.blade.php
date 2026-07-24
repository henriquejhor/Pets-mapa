<div class="relative min-h-screen w-full overflow-hidden bg-gradient-to-br from-teal-50 via-sky-50 to-slate-100 px-4 pt-28 pb-12 sm:px-6 lg:px-8">
    <!-- Brilhos decorativos (dão textura ao fundo, coesão com a tela do mapa) -->
    <div aria-hidden="true" class="pointer-events-none absolute -top-32 right-0 h-[28rem] w-[28rem] rounded-full bg-teal-300/25 blur-3xl"></div>
    <div aria-hidden="true" class="pointer-events-none absolute top-1/3 -left-32 h-[28rem] w-[28rem] rounded-full bg-sky-300/20 blur-3xl"></div>

    <div class="relative mx-auto max-w-6xl">

        @if($selectedPet)
            {{-- ================= DETALHE DO PET ================= --}}
            <div class="overflow-hidden rounded-3xl border border-white/70 bg-white shadow-2xl shadow-teal-900/10 ring-1 ring-slate-900/5 flex flex-col md:flex-row">

                <!-- Informações -->
                <div class="flex flex-1 flex-col justify-between p-8 order-2 md:order-1">
                    <div>
                        <div class="mb-5 flex flex-wrap items-center gap-3">
                            <h2 class="text-3xl font-bold text-slate-800">
                                {{ $selectedPet->name ?? 'Sem nome' }}
                            </h2>
                            <span class="inline-flex items-center rounded-full px-3 py-1.5 text-sm font-semibold uppercase tracking-wide
                                {{ $selectedPet->type === 'perdido'
                                    ? 'bg-rose-100 text-rose-700'
                                    : 'bg-teal-100 text-teal-700' }}">
                                <i class="fa-solid fa-paw mr-1.5"></i>
                                {{ ucfirst($selectedPet->type) }}
                            </span>
                        </div>

                        <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div class="flex items-center gap-3 rounded-2xl border border-slate-100 bg-slate-50 p-4">
                                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-teal-600 text-white">
                                    <i class="fa-solid fa-location-dot"></i>
                                </span>
                                <div>
                                    <span class="block text-xs font-bold uppercase tracking-wide text-slate-400">Cidade</span>
                                    <span class="text-base font-semibold text-slate-700">{{ $selectedPet->city ?? 'Não informada' }}</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 rounded-2xl border border-slate-100 bg-slate-50 p-4">
                                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-teal-600 text-white">
                                    <i class="fa-solid fa-phone"></i>
                                </span>
                                <div>
                                    <span class="block text-xs font-bold uppercase tracking-wide text-slate-400">Telefone</span>
                                    <span class="text-base font-semibold text-slate-700">{{ $selectedPet->telefone ?? 'Não informado' }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="mb-8 rounded-2xl border border-slate-100 bg-slate-50 p-5">
                            <span class="mb-2 block text-xs font-bold uppercase tracking-wide text-slate-400">
                                <i class="fa-solid fa-file-lines mr-1"></i> Descrição
                            </span>
                            <p class="text-base leading-relaxed text-slate-600">
                                {{ $selectedPet->description ?? 'Nenhuma descrição informada.' }}
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3">
                        <a href="{{ route('pets.index') }}"
                           class="inline-flex w-full items-center justify-center rounded-xl bg-teal-600 px-6 py-3 text-base font-semibold text-white shadow-md shadow-teal-600/25 transition-colors duration-200 hover:bg-teal-700 sm:w-auto">
                            <i class="fa-solid fa-arrow-left mr-2"></i>
                            Voltar à Lista Completa
                        </a>
                        @php
                            $detailCleanedPhone = preg_replace('/\D/', '', $selectedPet->telefone ?? '');
                            $detailMessage = "Olá, vi o seu pet " . ($selectedPet->name ?? 'perdido') . " na plataforma e gostaria de ajudar!";
                            $detailWaUrl = "https://wa.me/55" . $detailCleanedPhone . "?text=" . urlencode($detailMessage);
                        @endphp
                        <a href="{{ $detailWaUrl }}" target="_blank"
                           class="inline-flex w-full items-center justify-center rounded-xl bg-green-500 px-6 py-3 text-base font-semibold text-white shadow-md shadow-green-500/25 transition-colors duration-200 hover:bg-green-600 sm:w-auto">
                            <i class="fa-brands fa-whatsapp text-xl mr-2"></i>
                            Conversar no WhatsApp
                        </a>
                    </div>
                </div>

                <!-- Imagem -->
                <div class="relative order-1 h-64 w-full bg-slate-100 md:order-2 md:h-auto md:w-2/5">
                    @if($selectedPet->image_path)
                        <img src="{{ asset('storage/'.$selectedPet->image_path) }}"
                             alt="Foto de {{ $selectedPet->name ?? 'pet' }}"
                             class="absolute inset-0 h-full w-full object-cover">
                    @else
                        <img src="{{ asset('LogoNova.png') }}"
                             alt="Foto padrão"
                             class="absolute inset-0 h-full w-full object-contain p-8 opacity-70">
                    @endif
                </div>
            </div>

        @else
            {{-- ================= LISTAGEM ================= --}}

            <!-- Cabeçalho -->
            <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full bg-teal-100 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-teal-700">
                        <i class="fa-solid fa-paw"></i>
                        Adoção e Resgate
                    </span>
                    <h1 class="mt-3 text-2xl font-bold tracking-tight text-slate-800 text-balance sm:text-3xl">
                        Pets Perdidos e Encontrados
                    </h1>
                    <p class="mt-1 max-w-xl text-sm leading-relaxed text-slate-500 text-pretty">
                        Ajude a reunir pets com suas famílias. Clique em um card para ver todos os detalhes.
                    </p>
                </div>

                <!-- Barra de Pesquisa -->
                <div class="relative w-full sm:w-72">
                    <i class="fa-solid fa-magnifying-glass pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                    <input type="text"
                           wire:model.live="search"
                           placeholder="Buscar por nome, cidade ou tipo"
                           class="w-full rounded-full border border-white/70 bg-white/80 py-2.5 pl-11 pr-4 text-sm text-slate-700 shadow-sm backdrop-blur transition placeholder:text-slate-400 focus:border-teal-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-teal-500/20">
                </div>
            </div>

            @if($pets->isEmpty())
                <div class="flex flex-col items-center justify-center gap-4 rounded-3xl border border-white/70 bg-white/80 px-6 py-20 text-center shadow-xl shadow-teal-900/5 backdrop-blur">
                    <span class="flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                        <i class="fa-solid fa-paw text-2xl"></i>
                    </span>
                    <div>
                        <p class="text-base font-semibold text-slate-600">
                            @if($search)
                                Nenhum pet encontrado para "{{ $search }}"
                            @else
                                Nenhum pet cadastrado ainda.
                            @endif
                        </p>
                        <p class="mt-1 text-sm text-slate-400">Tente ajustar sua busca ou volte mais tarde.</p>
                    </div>
                </div>
            @else
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($pets as $pet)
                        <div class="group flex flex-col overflow-hidden rounded-3xl border border-white/70 bg-white shadow-xl shadow-teal-900/5 ring-1 ring-slate-900/5 transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl hover:shadow-teal-900/15">

                            <!-- Foto full-bleed com overlay -->
                            <a href="{{ url('/pets/' . $pet->id) }}" class="relative h-56 w-full overflow-hidden bg-slate-100">
                                @if($pet->image_path)
                                    <img src="{{ asset('storage/'.$pet->image_path) }}"
                                         alt="Foto de {{ $pet->name ?? 'pet' }}"
                                         class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
                                @else
                                    <img src="{{ asset('LogoNova.png') }}"
                                         alt="Foto padrão"
                                         class="h-full w-full object-contain p-8 opacity-70">
                                @endif

                                <!-- Gradiente para legibilidade do texto -->
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 via-slate-900/10 to-transparent"></div>

                                <!-- Badge de status flutuante -->
                                <span class="absolute right-3 top-3 inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold uppercase tracking-wide shadow-sm backdrop-blur
                                    {{ $pet->type === 'perdido'
                                        ? 'bg-rose-500/90 text-white'
                                        : 'bg-teal-500/90 text-white' }}">
                                    <i class="fa-solid fa-paw"></i>
                                    {{ ucfirst($pet->type) }}
                                </span>

                                <!-- Nome + cidade sobre a foto -->
                                <div class="absolute inset-x-0 bottom-0 p-4">
                                    <h2 class="truncate text-xl font-bold text-white drop-shadow">
                                        {{ $pet->name ?? 'Sem nome' }}
                                    </h2>
                                    <div class="mt-0.5 flex items-center gap-1.5 text-sm text-white/85">
                                        <i class="fa-solid fa-location-dot text-xs"></i>
                                        <span class="truncate">{{ $pet->city ?? 'Local não informado' }}</span>
                                    </div>
                                </div>
                            </a>

                            <!-- Rodapé de "estatísticas": cidade, telefone, tipo, descrição -->
                            <div class="flex flex-1 flex-col p-5">
                                <a href="{{ url('/pets/' . $pet->id) }}">
                                    <div class="grid grid-cols-3 gap-2 border-b border-slate-100 pb-4">
                                        <div class="min-w-0">
                                            <span class="block text-[10px] font-bold uppercase tracking-wide text-slate-400">Cidade</span>
                                            <span class="mt-0.5 block truncate text-sm font-semibold text-slate-700">{{ $pet->city ?? '—' }}</span>
                                        </div>
                                        <div class="min-w-0">
                                            <span class="block text-[10px] font-bold uppercase tracking-wide text-slate-400">Telefone</span>
                                            <span class="mt-0.5 block truncate text-sm font-semibold text-slate-700">{{ $pet->telefone ?? '—' }}</span>
                                        </div>
                                        <div class="min-w-0">
                                            <span class="block text-[10px] font-bold uppercase tracking-wide text-slate-400">Tipo</span>
                                            <span class="mt-0.5 block truncate text-sm font-semibold text-slate-700">{{ ucfirst($pet->type) }}</span>
                                        </div>
                                    </div>

                                    <p class="mt-4 line-clamp-2 text-sm leading-relaxed text-slate-500">
                                        {{ $pet->description ?? 'Sem descrição disponível.' }}
                                    </p>
                                </a>

                                <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
                                    <a href="{{ url('/pets/' . $pet->id) }}" class="inline-flex items-center gap-2 text-sm font-semibold text-teal-700 transition-colors hover:text-teal-800">
                                        Ver detalhes
                                        <i class="fa-solid fa-arrow-right text-xs transition-transform duration-200 group-hover:translate-x-1"></i>
                                    </a>
                                    @php
                                        $cleanedPhone = preg_replace('/\D/', '', $pet->telefone ?? '');
                                        $message = "Olá, vi o seu pet " . ($pet->name ?? 'perdido') . " na plataforma e gostaria de ajudar!";
                                        $waUrl = "https://wa.me/55" . $cleanedPhone . "?text=" . urlencode($message);
                                    @endphp
                                    <a href="{{ $waUrl }}" target="_blank" class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-green-500 px-4 py-2 text-sm font-semibold text-white shadow-sm transition-colors duration-200 hover:bg-green-600">
                                        <i class="fa-brands fa-whatsapp text-lg"></i>
                                        WhatsApp
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        @endif
    </div>
</div>