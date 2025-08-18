<div>
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="md:flex md:items-center md:justify-between">
                <div class="flex-1 min-w-0">
                    <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:text-3xl sm:truncate">
                        {{ $team->name }}
                    </h2>
                    <div class="mt-1 flex flex-col sm:flex-row sm:flex-wrap sm:mt-0 sm:space-x-6">
                        @if($team->sport_type)
                            <div class="mt-2 flex items-center text-sm text-gray-500">
                                <svg class="flex-shrink-0 mr-1.5 h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm3 2h6v4H7V5zm8 8v2h1v-2h-1zm-2-8h2v2h-2V5zM5 15v-2h1v2H5zm2-8H5v4h2V7zm-1 6h6v4H6v-4zm8 4v-4h2v4h-2zm-1-6h4v2h-4v-2z" clip-rule="evenodd" />
                                </svg>
                                {{ $team->sport_type }}
                            </div>
                        @endif
                        @if($team->region)
                            <div class="mt-2 flex items-center text-sm text-gray-500">
                                <svg class="flex-shrink-0 mr-1.5 h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd" />
                                </svg>
                                {{ $team->region }}
                            </div>
                        @endif
                    </div>
                </div>
                <div class="mt-4 flex space-x-3 md:mt-0 md:ml-4">
                    <a href="{{ route('teams.edit', $team) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Edit Team
                    </a>
                    <a href="{{ route('teams.index') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Back to Teams
                    </a>
                </div>
            </div>

            <div class="mt-8">
                <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                    <div class="px-4 py-5 sm:px-6">
                        <div class="flex flex-col md:flex-row">
                            <div class="md:w-1/3 lg:w-1/4">
                                <div class="flex justify-center">
                                    @if($team->logo)
                                        <img class="h-48 w-48 rounded-full object-cover border-4 border-gray-200" src="{{ asset('storage/' . $team->logo) }}" alt="{{ $team->name }} logo">
                                    @else
                                        <div class="h-48 w-48 rounded-full bg-gray-200 flex items-center justify-center">
                                            <svg class="h-24 w-24 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                            </svg>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <div class="mt-6 md:mt-0 md:ml-8 md:flex-1">
                                @if($team->description)
                                    <div class="prose max-w-none">
                                        <h3 class="text-lg leading-6 font-medium text-gray-900">About</h3>
                                        <div class="mt-2 text-sm text-gray-600">
                                            {!! nl2br(e($team->description)) !!}
                                        </div>
                                    </div>
                                @else
                                    <p class="text-sm text-gray-500 italic">No description provided.</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Additional sections can be added here -->
            <div class="mt-8">
                <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                    <div class="px-4 py-5 sm:px-6">
                        <h3 class="text-lg leading-6 font-medium text-gray-900">Team Details</h3>
                        <p class="mt-1 max-w-2xl text-sm text-gray-500">Detailed information about the team.</p>
                    </div>
                    <div class="border-t border-gray-200 px-4 py-5 sm:px-6">
                        <dl class="grid grid-cols-1 gap-x-4 gap-y-8 sm:grid-cols-2">
                            <div class="sm:col-span-1">
                                <dt class="text-sm font-medium text-gray-500">Team Name</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $team->name }}</dd>
                            </div>
                            @if($team->sport_type)
                                <div class="sm:col-span-1">
                                    <dt class="text-sm font-medium text-gray-500">Sport Type</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ $team->sport_type }}</dd>
                                </div>
                            @endif
                            @if($team->region)
                                <div class="sm:col-span-1">
                                    <dt class="text-sm font-medium text-gray-500">Region</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ $team->region }}</dd>
                                </div>
                            @endif
                            <div class="sm:col-span-1">
                                <dt class="text-sm font-medium text-gray-500">Created</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $team->created_at->format('M d, Y') }}</dd>
                            </div>
                            <div class="sm:col-span-1">
                                <dt class="text-sm font-medium text-gray-500">Last Updated</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $team->updated_at->format('M d, Y') }}</dd>
                            </div>
                        </dl>
                    </div>
                </div>
            </div>

            <!-- Players Section (to be implemented) -->
            <div class="mt-8">
                <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                    <div class="px-4 py-5 sm:px-6">
                        <h3 class="text-lg leading-6 font-medium text-gray-900">Players</h3>
                        <p class="mt-1 max-w-2xl text-sm text-gray-500">Players associated with this team.</p>
                    </div>
                    <div class="border-t border-gray-200 px-4 py-5 sm:px-6">
                        <p class="text-sm text-gray-500 italic">Players functionality will be implemented in a future update.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
