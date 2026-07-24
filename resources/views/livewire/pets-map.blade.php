<div class="relative min-h-screen w-full overflow-hidden bg-gradient-to-br from-teal-50 via-sky-50 to-slate-100 px-4 pt-28 pb-12 sm:px-6 lg:px-8">
    <!-- Brilhos decorativos (dão textura ao fundo, substituem a estampa) -->
    <div aria-hidden="true" class="pointer-events-none absolute -top-32 right-0 h-[28rem] w-[28rem] rounded-full bg-teal-300/25 blur-3xl"></div>
    <div aria-hidden="true" class="pointer-events-none absolute top-1/3 -left-32 h-[28rem] w-[28rem] rounded-full bg-sky-300/20 blur-3xl"></div>

    <div class="relative mx-auto max-w-7xl">

        <!-- Cabeçalho enxuto, alinhado à esquerda -->
        <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <span class="inline-flex items-center gap-2 rounded-full bg-teal-100 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-teal-700">
                    <i class="fa-solid fa-map-location-dot"></i>
                    Mapa Interativo
                </span>
                <h1 class="mt-3 text-2xl font-bold tracking-tight text-slate-800 text-balance sm:text-3xl">
                    Encontre ou Cadastre um Pet
                </h1>
                <p class="mt-1 max-w-xl text-sm leading-relaxed text-slate-500 text-pretty">
                    @auth
                        Clique em qualquer ponto do mapa para cadastrar um pet perdido ou encontrado.
                    @else
                        Explore os pets cadastrados perto de você. Faça login para publicar um novo registro.
                    @endauth
                </p>
            </div>

            <span class="inline-flex items-center gap-2 self-start rounded-full border border-white/60 bg-white/70 px-3 py-1.5 text-sm font-medium text-slate-600 shadow-sm backdrop-blur sm:self-auto">
                <i class="fa-solid fa-paw text-teal-600"></i>
                {{ $pets->count() }} {{ Str::plural('pet', $pets->count()) }} no mapa
            </span>
        </div>

        <!-- Layout de duas colunas: Mapa (protagonista) + Painel de Pets -->
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-[minmax(0,1fr)_360px]">

            <!-- MAPA -->
            <div class="overflow-hidden rounded-3xl border border-white/70 bg-white shadow-2xl shadow-teal-900/10 ring-1 ring-slate-900/5">
                <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-teal-600 text-white shadow-md shadow-teal-600/20">
                            <i class="fa-solid fa-location-dot"></i>
                        </span>
                        <div>
                            <h2 class="text-base font-semibold text-slate-800">Localização dos Pets</h2>
                            <p class="text-sm text-slate-400">Use a busca para navegar até sua rua ou cidade</p>
                        </div>
                    </div>
                    @auth
                        <span class="hidden items-center gap-2 rounded-full bg-amber-50 px-3 py-1.5 text-xs font-medium text-amber-700 sm:inline-flex">
                            <i class="fa-solid fa-hand-pointer"></i>
                            Clique no mapa para cadastrar
                        </span>
                    @endauth
                </div>

                <div class="p-3 sm:p-4">
                    <div wire:ignore style="position: relative; z-index: 0;">
                        <div id="map" style="height: 560px; width: 100%;" class="rounded-2xl overflow-hidden ring-1 ring-slate-200"></div>
                    </div>
                </div>
            </div>

            <!-- PAINEL DE PETS -->
            <aside class="rounded-3xl border border-white/70 bg-white shadow-2xl shadow-teal-900/10 ring-1 ring-slate-900/5">
                <div class="flex items-center justify-between rounded-t-3xl border-b border-slate-100 bg-gradient-to-r from-teal-600 to-teal-500 px-5 py-4">
                    <h2 class="text-base font-semibold text-white">Pets cadastrados</h2>
                    <span class="rounded-full bg-white/25 px-2.5 py-0.5 text-xs font-semibold text-white">{{ $pets->count() }}</span>
                </div>

                @if($pets->isEmpty())
                    <div class="flex flex-col items-center justify-center gap-3 px-6 py-16 text-center">
                        <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                            <i class="fa-solid fa-paw text-2xl"></i>
                        </span>
                        <p class="text-sm font-medium text-slate-500">Nenhum pet cadastrado ainda.</p>
                    </div>
                @else
                    <!-- Coluna rolável no desktop, carrossel horizontal no mobile -->
                    <div class="flex snap-x gap-4 overflow-x-auto p-4 lg:max-h-[560px] lg:flex-col lg:snap-none lg:overflow-x-visible lg:overflow-y-auto">
                        @foreach($pets as $pet)
                            <a href="{{ url('/pets/' . $pet->id) }}"
                               data-pet-focus="{{ $pet->id }}"
                               class="group flex w-56 shrink-0 snap-start flex-col overflow-hidden rounded-2xl border border-slate-200 bg-slate-50/60 transition-all duration-200 hover:-translate-y-0.5 hover:border-teal-300 hover:bg-white hover:shadow-lg hover:shadow-teal-600/10 lg:w-auto lg:flex-row lg:items-center lg:gap-3 lg:p-2">
                                <div class="relative h-36 w-full shrink-0 overflow-hidden bg-slate-100 lg:h-16 lg:w-16 lg:rounded-xl">
                                    @if($pet->image_path)
                                        <img src="{{ asset('storage/'.$pet->image_path) }}"
                                             alt="Foto de {{ $pet->name ?? 'pet' }}"
                                             class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105">
                                    @else
                                        <img src="{{ asset('LogoNova.png') }}"
                                             alt="Foto padrão"
                                             class="h-full w-full object-contain p-2 opacity-70">
                                    @endif
                                    <span class="absolute left-2 top-2 inline-flex items-center rounded-full px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide lg:hidden
                                        {{ $pet->type === 'perdido'
                                            ? 'bg-rose-100 text-rose-700'
                                            : 'bg-teal-100 text-teal-700' }}">
                                        {{ ucfirst($pet->type) }}
                                    </span>
                                </div>

                                <div class="flex min-w-0 flex-1 flex-col gap-1 p-3 lg:p-0 lg:pr-2">
                                    <h3 class="truncate text-sm font-semibold text-slate-800 group-hover:text-teal-700">
                                        {{ $pet->name ?? 'Sem nome' }}
                                    </h3>
                                    <div class="flex items-center gap-1.5 text-xs text-slate-400">
                                        <i class="fa-solid fa-location-dot"></i>
                                        <span class="truncate">{{ $pet->city ?? 'Local não informado' }}</span>
                                    </div>
                                    <span class="mt-0.5 hidden w-fit items-center rounded-full px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide lg:inline-flex
                                        {{ $pet->type === 'perdido'
                                            ? 'bg-rose-100 text-rose-700'
                                            : 'bg-teal-100 text-teal-700' }}">
                                        {{ ucfirst($pet->type) }}
                                    </span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </aside>
        </div>
    </div>

    @php
        $jsPets = $pets->map(function($p){
            return [
                'id' => $p->id,
                'name' => $p->name,
                'type' => $p->type,
                'latitude' => $p->latitude,
                'longitude' => $p->longitude,
                'city' => $p->city,
                'telefone' => $p->telefone,
                'image' => $p->image_path ? asset('storage/' . $p->image_path) : null,
            ];
        });
    @endphp

    <script>
        setTimeout(function() {
            if (!document.getElementById('map') || typeof L === 'undefined') return;

            const map = L.map('map').setView([-22.8886768, -48.4500518], 13);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

            const geocoder = L.Control.geocoder({ defaultMarkGeocode: false }).addTo(map);

            setTimeout(() => {
                const btn = document.querySelector('.leaflet-control-geocoder .leaflet-control-geocoder-icon');
                if(btn) btn.click();
                const input = document.querySelector('.leaflet-control-geocoder form input');
                if(input) input.placeholder = 'Digite sua rua ou cidade';
            }, 500);

            geocoder.on('markgeocode', function(e){
                map.setView(e.geocode.center, 15);
            });

            function escapeHtml(str){
                return String(str || '').replace(/[&<>"'`=\/]/g, function(s){
                    return ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;','/':'&#x2F;','`':'&#x60;','=':'&#x3D;'})[s];
                });
            }

            const markers = {};
            const pets = @json($jsPets);
            pets.forEach(pet => {
                if(!pet.latitude || !pet.longitude) return;
                const iconUrl = pet.image || '/map dog.png';
                const icon = L.icon({ iconUrl, iconSize:[40,40] });
                const marker = L.marker([parseFloat(pet.latitude), parseFloat(pet.longitude)], { icon }).addTo(map);
                let popupHtml = `<strong>${escapeHtml(pet.name || 'Sem nome')}</strong><br>`;
                if(pet.city) popupHtml += `📍 Cidade: ${escapeHtml(pet.city)}<br>`;
                if(pet.telefone) popupHtml += `📞 Telefone: ${escapeHtml(pet.telefone)}<br>`;
                popupHtml += `<a href="/pets/${pet.id}" class="text-blue-600 underline">Clique para mais informações</a>`;
                marker.bindPopup(popupHtml);
                markers[pet.id] = marker;
            });

            // Sincronia: passar o mouse num card do painel foca o pet no mapa
            document.querySelectorAll('[data-pet-focus]').forEach(function(card){
                card.addEventListener('mouseenter', function(){
                    const m = markers[card.getAttribute('data-pet-focus')];
                    if(m){ map.flyTo(m.getLatLng(), 15, { duration: 0.6 }); m.openPopup(); }
                });
            });

            @auth
                // Clique no mapa abre modal
                map.on('click', function(e){
                    @this.openPetModal(e.latlng.lat, e.latlng.lng);
                });
            @endauth
        }, 500);
    </script>


    <!-- Modal de Cadastro -->
    <div
        x-data="{ open: @entangle('showModal') }"
        x-show="open"
        x-cloak
        x-transition.opacity.duration.300ms
        @keydown.escape.window="open = false; $wire.showModal = false"
        class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4"
        @click="open = false; $wire.showModal = false"
    >
        <div
            x-show="open"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-4 sm:scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
            class="w-full max-w-lg max-h-[90vh] overflow-y-auto rounded-3xl bg-white shadow-2xl"
            @click.stop
        >
            <!-- Header do modal -->
            <div class="flex items-center justify-between border-b border-slate-100 px-6 py-5">
                <div class="flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-teal-600 text-white shadow-md shadow-teal-600/20">
                        <i class="fa-solid fa-paw"></i>
                    </span>
                    <h2 class="text-lg font-bold text-slate-800">Cadastrar Pet</h2>
                </div>
                <button @click="open=false;$wire.showModal=false"
                        class="flex h-9 w-9 items-center justify-center rounded-full text-slate-400 transition-colors duration-200 hover:bg-slate-100 hover:text-slate-600">
                    <span class="text-2xl leading-none">&times;</span>
                </button>
            </div>

            <div class="px-6 py-5">

                @if ($errors->any())
                    <div class="mb-4 flex w-full overflow-hidden rounded-xl border border-red-100 bg-red-50 shadow-sm">
                        <div class="flex w-12 items-center justify-center bg-red-500">
                            <i class="fas fa-exclamation-circle text-xl text-white"></i>
                        </div>
                        <div class="px-4 py-3">
                            <span class="font-semibold text-red-600">Erro de Validação</span>
                            <p class="text-sm text-slate-600">Por favor, corrija os erros abaixo.</p>
                        </div>
                    </div>
                @endif

                @if (session()->has('message'))
                    <div
                        x-data="{ show: true }"
                        x-show="show"
                        x-init="
                            setTimeout(() => {
                                show = false;
                                $wire.showModal = false;
                            }, 3000)
                        "
                        x-transition:leave="transition ease-in duration-300"
                        x-transition:leave-start="opacity-100"
                        x-transition:leave-end="opacity-0"
                        style="display: none;"
                        class="mb-4 flex w-full overflow-hidden rounded-xl border border-emerald-100 bg-emerald-50 shadow-sm"
                    >
                        <div class="flex w-12 items-center justify-center bg-emerald-500">
                            <svg class="h-6 w-6 fill-current text-white" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg">
                                <path d="M20 3.33331C10.8 3.33331 3.33337 10.8 3.33337 20C3.33337 29.2 10.8 36.6666 20 36.6666C29.2 36.6666 36.6667 29.2 36.6667 20C36.6667 10.8 29.2 3.33331 20 3.33331ZM16.6667 28.3333L8.33337 20L10.6834 17.65L16.6667 23.6166L29.3167 10.9666L31.6667 13.3333L16.6667 28.3333Z" />
                            </svg>
                        </div>
                        <div class="px-4 py-3">
                            <span class="font-semibold text-emerald-600">Sucesso</span>
                            <p class="text-sm text-slate-600">{{ session('message') }}</p>
                        </div>
                    </div>
                @endif

                <form wire:submit.prevent="submit" enctype="multipart/form-data">
                    <div class="space-y-4">
                        <div>
                            <label class="mb-1.5 block text-sm font-semibold text-slate-700">Nome do pet</label>
                            <input type="text" wire:model="name"
                                   class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-slate-800 transition focus:border-teal-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-teal-500/20 @error('name') border-red-400 @enderror">
                            @error('name') <span class="mt-1 block text-sm text-red-500">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="mb-1.5 block text-sm font-semibold text-slate-700">Tipo</label>
                            <select wire:model="type"
                                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-slate-800 transition focus:border-teal-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-teal-500/20 @error('type') border-red-400 @enderror">
                                <option value="">Selecione</option>
                                <option value="perdido">Perdido</option>
                                <option value="encontrado">Encontrado</option>
                            </select>
                            @error('type') <span class="mt-1 block text-sm text-red-500">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="mb-1.5 block text-sm font-semibold text-slate-700">Descrição</label>
                            <textarea wire:model="description"
                                      rows="3"
                                      maxlength="100"
                                      class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-slate-800 transition focus:border-teal-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-teal-500/20 @error('description') border-red-400 @enderror"></textarea>
                            @error('description') <span class="mt-1 block text-sm text-red-500">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="mb-1.5 block text-sm font-semibold text-slate-700">Telefone</label>
                            <input type="text" wire:model="telefone"
                                   class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-slate-800 transition focus:border-teal-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-teal-500/20 @error('telefone') border-red-400 @enderror">
                            @error('telefone') <span class="mt-1 block text-sm text-red-500">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="mb-1.5 block text-sm font-semibold text-slate-700">Cidade</label>
                            <input type="text" wire:model="city"
                                   class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-slate-800 transition focus:border-teal-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-teal-500/20 @error('city') border-red-400 @enderror">
                            @error('city') <span class="mt-1 block text-sm text-red-500">{{ $message }}</span> @enderror
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="mb-1.5 block text-sm font-semibold text-slate-700">Latitude</label>
                                <input type="text" wire:model="latitude"
                                       class="w-full rounded-xl border border-slate-200 bg-slate-100 px-3.5 py-2.5 text-slate-500 @error('latitude') border-red-400 @enderror"
                                       readonly>
                                @error('latitude') <span class="mt-1 block text-sm text-red-500">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="mb-1.5 block text-sm font-semibold text-slate-700">Longitude</label>
                                <input type="text" wire:model="longitude"
                                       class="w-full rounded-xl border border-slate-200 bg-slate-100 px-3.5 py-2.5 text-slate-500 @error('longitude') border-red-400 @enderror"
                                       readonly>
                                @error('longitude') <span class="mt-1 block text-sm text-red-500">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div>
                            <label class="mb-1.5 block text-sm font-semibold text-slate-700">Foto do Pet</label>
                            <input type="file" wire:model="image"
                                   class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-600 transition file:mr-3 file:rounded-lg file:border-0 file:bg-teal-600 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-teal-700 focus:border-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-500/20 @error('image') border-red-400 @enderror">

                            @if ($image)
                                <div class="mt-3">
                                    <span class="mb-1 block text-sm font-medium text-slate-600">Preview:</span>
                                    <img src="{{ $image->temporaryUrl() }}"
                                        class="h-24 w-24 rounded-xl object-cover shadow-lg ring-1 ring-slate-200">
                                </div>
                            @endif

                            @error('image') <span class="mt-1 block text-sm text-red-500">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="mt-6 flex gap-3 border-t border-slate-100 pt-5">
                        <button type="button"
                                @click="open = false; $wire.showModal = false"
                                class="flex-1 rounded-xl border border-slate-200 bg-white px-4 py-2.5 font-semibold text-slate-600 transition-colors duration-200 hover:bg-slate-50">
                            Cancelar
                        </button>
                        <button type="submit"
                                class="flex-1 rounded-xl bg-teal-600 px-4 py-2.5 font-semibold text-white shadow-md shadow-teal-600/25 transition-colors duration-200 hover:bg-teal-700">
                            Cadastrar Pet
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>