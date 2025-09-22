@section('title', 'Dashboard')

<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-xl sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200 sm:px-20">
                    <div class="flex flex-col items-center justify-evenly">
                        <x-jet-application-logo />
                        <div class="mt-3 text-2xl">
                            Welcome to PELCO 1 Reminder Admin Panel
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 bg-gray-200 bg-opacity-25 md:grid-cols-2">
                    <!-- Announcements -->
                    <div class="p-6">
                        <div class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
                            </svg>
                            <div class="ml-4 text-lg font-semibold leading-7 text-gray-600">
                                <a href="{{ route('announcements.index') }}">Announcements</a>
                            </div>
                        </div>

                        <div class="ml-12">
                            <div class="mt-2 text-sm text-gray-500">
                                View and create announcements that the mobile app users will see.
                            </div>
                            <div class="mt-2 text-sm text-gray-500">
                                <strong>Number of announcements:</strong> {{ $announcementsCount }}
                            </div>

                            <a href="{{ route('announcements.index') }}">
                                <div class="flex items-center mt-3 text-sm font-semibold text-indigo-700">
                                    <div>See All Announcements</div>

                                    <div class="ml-1 text-indigo-500">
                                        <svg viewBox="0 0 20 20" fill="currentColor" class="w-4 h-4"><path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>

                    <!-- Schedules -->
                    <div class="p-6 border-t border-gray-200 md:border-t-0 md:border-l">
                        <div class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <div class="ml-4 text-lg font-semibold leading-7 text-gray-600">
                                <a href="{{ route('schedules.index') }}">Schedules</a>
                            </div>
                        </div>

                        <div class="ml-12">
                            <div class="mt-2 text-sm text-gray-500">
                                View and create schedule of power interruptions that the mobile app users will see.
                            </div>
                            <div class="mt-2 text-sm text-gray-500">
                                <strong>Number of schedules:</strong> {{ $schedulesCount }}
                            </div>

                            <a href="{{ route('schedules.index') }}">
                                <div class="flex items-center mt-3 text-sm font-semibold text-indigo-700">
                                    <div>See All Schedules</div>

                                    <div class="ml-1 text-indigo-500">
                                        <svg viewBox="0 0 20 20" fill="currentColor" class="w-4 h-4"><path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>

                    <!-- Users -->
                    <div class="p-6 border-t border-gray-200">
                        <div class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                              </svg>
                            <div class="ml-4 text-lg font-semibold leading-7 text-gray-600">
                                <a href="{{ route('users.admins') }}">Users</a>
                            </div>
                        </div>

                        <div class="ml-12">
                            <div class="mt-2 text-sm text-gray-500">
                                View admin users and consumer users that uses the mobile app.
                            </div>
                            <div class="mt-2 text-sm text-gray-500">
                                <strong>Number of admin users:</strong> {{ $adminAccountsCount }}
                            </div>
                            <div class="mt-2 text-sm text-gray-500">
                                <strong>Number of consumer users:</strong> {{ $consumerAccountsCount }}
                            </div>

                            <a href="{{ route('users.admins') }}">
                                <div class="flex items-center mt-3 text-sm font-semibold text-indigo-700">
                                    <div>See Admin Users</div>

                                    <div class="ml-1 text-indigo-500">
                                        <svg viewBox="0 0 20 20" fill="currentColor" class="w-4 h-4"><path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                                    </div>
                                </div>
                            </a>

                            <a href="{{ route('users.consumers') }}">
                                <div class="flex items-center mt-3 text-sm font-semibold text-indigo-700">
                                    <div>See Consumer Users</div>

                                    <div class="ml-1 text-indigo-500">
                                        <svg viewBox="0 0 20 20" fill="currentColor" class="w-4 h-4"><path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>

                    <!-- Data -->
                    <div class="p-6 border-t border-gray-200 md:border-l">
                        <div class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                            </svg>
                            <div class="ml-4 text-lg font-semibold leading-7 text-gray-600">
                                <a href="{{ route('data.consumers') }}">Data</a>
                            </div>
                        </div>

                        <div class="ml-12">
                            <div class="mt-2 text-sm text-gray-500">
                                View dummy data and send sample monthly bill notification to mobile app users.
                            </div>
                            <div class="mt-2 text-sm text-gray-500">
                                <strong>Number of consumers registered in mobile app:</strong> {{ $registeredConsumersCount }}
                            </div>

                            <a href="{{ route('data.consumers') }}">
                                <div class="flex items-center mt-3 text-sm font-semibold text-indigo-700">
                                    <div>See Dummy Data</div>

                                    <div class="ml-1 text-indigo-500">
                                        <svg viewBox="0 0 20 20" fill="currentColor" class="w-4 h-4"><path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
