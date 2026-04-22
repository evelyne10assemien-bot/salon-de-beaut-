@extends('layouts.sidebar')

@section('content')
<div class="p-4">
    <div class="p-6">
        <!-- Header avec navigation -->
        <div class="mb-8">
            <nav class="flex mb-4" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3">
                    <li class="inline-flex items-center">
                        <a href="{{ route('employees.index') }}" class="text-gray-700 hover:text-gray-900 inline-flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                            </svg>
                            Équipes
                        </a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                            </svg>
                            <span class="ml-1 text-gray-500 md:ml-2">Détails</span>
                        </div>
                    </li>
                </ol>
            </nav>
            <h1 class="text-3xl font-bold text-gray-900">{{ $employee->nom_complet }}</h1>
            <p class="text-gray-600 mt-2">{{ $employee->poste }}</p>
        </div>

        <!-- Informations principales -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
            <!-- Profil -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <div class="text-center">
                        <div class="w-24 h-24 bg-gray-300 rounded-full mx-auto flex items-center justify-center mb-4">
                            <span class="text-gray-600 font-bold text-2xl">{{ substr($employee->nom, 0, 1) }}{{ substr($employee->prenom, 0, 1) }}</span>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900">{{ $employee->nom_complet }}</h3>
                        <p class="text-gray-600">{{ $employee->poste }}</p>
                        
                        <div class="mt-4 flex justify-center">
                            @if($employee->actif)
                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                    Actif
                                </span>
                            @else
                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                    Inactif
                                </span>
                            @endif
                        </div>
                    </div>
                    
                    <div class="mt-6 space-y-3">
                        <div class="flex items-center text-sm">
                            <svg class="w-5 h-5 text-gray-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            <span class="text-gray-600">{{ $employee->email ?? 'Non renseigné' }}</span>
                        </div>
                        <div class="flex items-center text-sm">
                            <svg class="w-5 h-5 text-gray-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                            <span class="text-gray-600">{{ $employee->telephone ?? 'Non renseigné' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Informations détaillées -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Performance -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Performance</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-600">Objectif CA Mensuel</p>
                            <p class="text-xl font-semibold text-gray-900">{{ number_format($employee->objectif_ca_mensuel, 0, ',', ' ') }} FCFA</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Taux de Commission</p>
                            <p class="text-xl font-semibold text-gray-900">{{ $employee->taux_commission }}%</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Performance du Mois</p>
                            <div class="flex items-center">
                                <div class="text-xl font-semibold text-gray-900">{{ $employee->performance_mois ?? 0 }}%</div>
                                <div class="ml-3 flex-1 bg-gray-200 rounded-full h-2">
                                    <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $employee->performance_mois ?? 0 }}%"></div>
                                </div>
                            </div>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Disponibilité du Jour</p>
                            @if($employee->disponible_jour)
                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                    Disponible
                                </span>
                            @else
                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                    Non disponible
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Services pratiqués -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Services Pratiqués</h2>
                    @if($employee->services_pratiques && count($employee->services_pratiques) > 0)
                        <div class="flex flex-wrap gap-2">
                            @foreach($services->whereIn('id', $employee->services_pratiques) as $service)
                                <span class="px-3 py-1 bg-blue-100 text-blue-800 text-sm rounded-full">
                                    {{ $service->nom }}
                                </span>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500">Aucun service spécifié</p>
                    @endif
                </div>

                <!-- Horaires de travail -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Horaires de Travail</h2>
                    @if($employee->jours_travailles && count($employee->jours_travailles) > 0)
                        <div class="space-y-2">
                            @foreach($employee->jours_travailles as $jour)
                                <div class="flex items-center justify-between py-2 border-b border-gray-100">
                                    <span class="font-medium text-gray-900">{{ $jour }}</span>
                                    @if(isset($employee->plages_horaires[$jour]))
                                        <span class="text-sm text-gray-600">
                                            {{ $employee->plages_horaires[$jour]['debut'] }} - {{ $employee->plages_horaires[$jour]['fin'] }}
                                        </span>
                                    @else
                                        <span class="text-sm text-gray-500">Non défini</span>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500">Aucun horaire défini</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex justify-end space-x-3">
            <a href="{{ route('employees.edit', $employee) }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors inline-flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Modifier
            </a>
            <a href="{{ route('employees.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors inline-flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Retour
            </a>
        </div>
    </div>
</div>
@endsection
