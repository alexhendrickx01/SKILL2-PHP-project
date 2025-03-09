<x-ttc-westel-layout>
    <div class="flex">
        <div class="w-full p-4">
            <div>
                <h1 class="font-bold text-2xl pb-2">Leden</h1>
                {{--Filters--}}
                <div class="text-2xl font-medium mb-2">Filters</div>
                    <div class="flex items-center gap-4 py-4">
                        <!-- Search Bar -->
                        <div class="relative w-full md:w-32">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                <svg class="w-4 h-4 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                                </svg>
                            </div>
                            <input type="search" id="search" class="block w-full p-2 pl-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-white focus:ring-2 focus:ring-green-500 focus:border-green-500" placeholder="Zoeken...">
                        </div>
                        {{-- toggle switch --}}
                        <div class="flex items-center">
                            <span class="mr-2">Actief:</span>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <x-ttcw.form.toggle-switch color="custom"/>
                            </label>
                        </div>
                        {{--Dropdown--}}
                        <div class="relative inline-block">
                            <div class="flex items-center">
                                <button id="dropdown-button" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                                    <span>Type</span>
                                    <svg class="ml-2 -mr-1 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>


                <!-- Users Table AI -->
                <div class="flex flex-col md:flex-row gap-6">
                    <div class="bg-white rounded-lg shadow-md md:w-2/3">
                        <div class="p-4 bg-gray-300">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead>
                                <tr>
                                    <th >Naam</th>
                                    <th >Email</th>
                                    <th >Telefoonnummer</th>
                                    <th >Actief</th>
                                    <th >Type</th>
                                        {{--
                                        <th class="px-4 py-3 text-sm font-semibold text-gray-900">
                                            <button class="text-white bg-green-500 rounded-full p-1 hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                    <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                                                </svg>
                                            </button>
                                        </th>--}}
                                </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                @foreach($users as $user)
                                    <tr>

                                        <td> {{$user->name}}</td>
                                        <td>{{$user->name}}</td>
                                        <td>{{$user->name}}</td>
                                        {{-- toggle switch --}}
                                        <td>
                                            <x-ttcw.form.toggle-switch color="custom"/>
                                        </td>
                                        {{-- type from database --}}
                                        <td>{{$user->name}}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                        <!-- Types Table AI -->
                        <div class="bg-white rounded-lg shadow-md md:w-1/3">
                            <div class="p-4">
                                <div class="flex justify-between items-center mb-4">
                                    <h2 class="text-lg font-semibold">Type</h2>
                                    <button class="text-white bg-green-500 rounded-full p-1 hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                                        </svg>
                                    </button>
                                </div>

                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead>
                                    <tr>
                                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-900">Naam</th>
                                        <th class="px-4 py-3 text-sm font-semibold text-gray-900"></th>
                                    </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200">
                                </table>
                            </div>
                        </div>

                    </div>

            </div>
        </div>
    </div>
</x-ttc-westel-layout>
