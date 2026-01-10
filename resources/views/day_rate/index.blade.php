<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Tasa del Día') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Success/Error Messages -->
            <div id="messageContainer" class="mb-4 hidden">
                <div id="messageContent" class="rounded-md p-4"></div>
            </div>

            <!-- Edit Form -->
            <div class="bg-white overflow-hidden shadow-lg sm:rounded-lg">
                <div class="p-8">
                    <div class="max-w-2xl mx-auto">
                        <!-- Header -->
                        <div class="text-center mb-8">
                            <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-100 rounded-full mb-4">
                                <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900 mb-2">Configuración de Tasa de Cambio</h3>
                            <p class="text-gray-600">
                                Esta tasa se utiliza para convertir precios de dólares (USD) a bolívares (VES).
                            </p>
                        </div>

                        <form id="updateRateForm">
                            @csrf
                            <div class="mb-8">
                                <label for="value" class="block text-sm font-medium text-gray-700 mb-2 text-center">
                                    Tasa de Cambio (Bs. por cada $1)
                                </label>
                                <div class="relative max-w-md mx-auto">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <span class="text-gray-500 text-lg font-semibold">Bs.</span>
                                    </div>
                                    <input 
                                        type="number" 
                                        name="value" 
                                        id="value" 
                                        step="0.01" 
                                        min="0" 
                                        max="999999.99"
                                        value="{{ $dayRate->value }}"
                                        class="pl-14 pr-4 py-3 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 text-lg text-center font-semibold"
                                        required
                                    >
                                </div>
                                <p class="mt-3 text-sm text-gray-500 text-center">
                                    Última actualización: {{ $dayRate->updated_at->format('d/m/Y h:i A') }}
                                </p>
                            </div>

                            <div class="flex flex-col items-center space-y-4">
                                <button 
                                    type="submit" 
                                    id="submitBtn"
                                    class="inline-flex items-center px-6 py-3 bg-blue-600 border border-transparent rounded-lg font-semibold text-sm text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-md"
                                >
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    Actualizar Tasa
                                </button>

                                <div class="text-xs text-gray-400">
                                    ID del registro: <span class="font-mono bg-gray-100 px-2 py-1 rounded">{{ $dayRate->id }}</span>
                                </div>
                            </div>
                        </form>

                        <!-- Info Box -->
                        <div class="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-4">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm text-blue-700">
                                        <strong>Nota:</strong> Los precios en el sistema se almacenan en dólares (USD). Esta tasa se utiliza para mostrar el equivalente en bolívares (VES) cuando sea necesario.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @vite(['resources/js/day_rate.js'])

    <script>
        window.csrfToken = '{{ csrf_token() }}';
    </script>
</x-app-layout>
