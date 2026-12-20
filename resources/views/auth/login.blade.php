<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email o Nombre/DNI -->
        <div>
            <x-input-label for="email" value="Email (staff) o Nombre completo / C.I/NIT (clientes)" />
            <x-text-input id="email" class="block mt-1 w-full" type="text" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4" x-data="{ mostrar: false }">
            <x-input-label for="password" value="Contraseña (los clientes: su C.I/NIT)" />

            <div class="relative">
                <x-text-input id="password" class="block mt-1 w-full pr-10"
                                type="password"
                                x-bind:type="mostrar ? 'text' : 'password'"
                                name="password"
                                required autocomplete="current-password" />

                <button type="button" @click="mostrar = !mostrar"
                        class="absolute inset-y-0 right-0 mt-1 flex items-center pr-3 text-gray-400 hover:text-gray-600">
                    <i class="fas" :class="mostrar ? 'fa-eye-slash' : 'fa-eye'"></i>
                </button>
            </div>

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-brand-600 shadow-sm focus:ring-brand-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">Recordarme</span>
            </label>
        </div>

        <div class="flex items-center justify-center mt-4">
            <x-primary-button>
                Iniciar sesión
            </x-primary-button>
        </div>
    </form>

    <div class="mt-6 pt-4 border-t text-center">
        <a href="{{ route('rastreo.index') }}" class="text-sm text-gray-600 hover:text-gray-900 underline">
            ¿Querés consultar el estado de tu trámite sin iniciar sesión?
        </a>
    </div>

    {{-- WebMCP: los agentes del navegador pueden ir a la consulta pública. Sin soporte del navegador no hace nada. --}}
    <script>
        if (navigator.modelContext?.registerTool) {
            Promise.resolve().then(() => navigator.modelContext.registerTool({
                name: 'abrir_consulta_de_tramite',
                description: 'Abre la página pública para consultar el estado de un trámite o expediente sin iniciar sesión.',
                inputSchema: { type: 'object', properties: {} },
                execute: async () => {
                    window.location.assign(@json(route('rastreo.index')));
                    return { content: [{ type: 'text', text: 'Se abrió la consulta de trámites.' }] };
                },
            })).catch((error) => console.warn('No se pudo registrar WebMCP:', error));
        }
    </script>
</x-guest-layout>
