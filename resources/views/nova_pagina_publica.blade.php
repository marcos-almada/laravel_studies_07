<x-guest-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            NOVA PÁGINA PÚBLICA
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{-- APRESENTAR OS DADOS DO USUÁRIO AUTENTICADO --}}

                    @auth
                    <p>Usuário: <strong>{{ Auth::user()->name }}</strong></p>
                    <p>E-mail: <strong>{{ Auth::user()->email }}</strong></p>
                    @else
                    <p>Você não está autenticado.</p>
                    @endauth

                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
