<div class="flex">
    <div class="w-4/5 p-4">
        <div>
            <div>
                <p class="font-bold text-xl pb-2">Leden</p>
                <div class="text-xl font-medium mb-2">Filters</div>
            </div>
            <div class="flex gap-4 py-4">
                {{--Filters hier--}}
                <!-- Search Bar -->
                <div class="relative w-full md:w-32">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                        <svg class="w-4 h-4 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                        </svg>
                    </div>
                    <x-input type="search" id="search" class="block w-full p-2 pl-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-white focus:ring-2 focus:ring-gray-500 focus:border-gray-500" placeholder="Zoeken...">

                    </x-input>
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
                        <button id="dropdown-button" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500">
                            <span>Type</span>
                            <svg class="ml-2 -mr-1 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
                        </button>
                    </div>
                </div>
            </div>


            <x-ttcw.section>
                <!-- Scrollbare container toegevoegd rondom de tabel -->
                <div class="h-96 overflow-y-auto
                    [&::-webkit-scrollbar]:w-2
                    [&::-webkit-scrollbar-track]:bg-gray-200
                    [&::-webkit-scrollbar-thumb]:bg-gray-400">
                    <table class="text-center w-full">
                        <colgroup>
                            <col class="w-max">
                            <col class="w-32">
                            <col class="w-34">
                            <col class="w-28">
                            <col class="w-34">
                            <col class="w-16">
                        </colgroup>
                        <thead class="sticky top-0 z-10">
                        <tr class="bg-gray-200 [&>th]:p-2">
                            <th class="text-left">Naam</th>
                            <th>Email</th>
                            <th>Telefoonnummer</th>
                            <th>Actief</th>
                            <th>Type</th>
                            <th class="text-center">
                                <a href="" class="flex justify-center">
                                    <x-phosphor-plus-circle class="w-6 text-gray-500 hover:text-success"/>
                                </a>
                            </th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($users as $user)

                            <tr class="border-t border-gray-300 [&>td]:p-2">
                                <td class="text-left font-semibold">{{$user->name}}</td>
                                <td>
                                    {{$user->email}}
                                </td>
                                <td>
                                    {{$user->telephone_number}}
                                </td>
                                <td>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <x-ttcw.form.toggle-switch color="custom"/>
                                    </label>
                                </td>
                                <td>
                                    {{$user->type_name}}
                                </td>

                                <td>
                                    <div class="flex gap-1 justify-center">
                                        <x-phosphor-pencil-line-duotone class="w-5 text-gray-500 hover:text-black"/>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </x-ttcw.section>
        </div>
    </div>



    <div class="w-1/5 p-4 mt-24">
        <div>
            <div>
                <p class="font-bold text-xl pb-2">Type</p>
            </div>
            <x-ttcw.section>
                <!-- Scrollbare container toegevoegd rondom de tabel -->
                <div class="h-96 overflow-y-auto
                    [&::-webkit-scrollbar]:w-2
                    [&::-webkit-scrollbar-track]:bg-gray-200
                    [&::-webkit-scrollbar-thumb]:bg-gray-400">
                    <table class="w-full">
                        <colgroup>
                            <col class="w-max">
                            <col class="w-16">
                        </colgroup>
                        <thead class="sticky top-0">
                        <tr class="text-left bg-gray-200 [&>th]:p-2">
                            <th>Naam</th>
                            <th class="text-center">
                                <a href="" class="flex justify-center">
                                    <x-phosphor-plus-circle class="w-6 text-gray-500 hover:text-success"/>
                                </a>
                            </th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($users as $user)
                            <tr class="border-t border-gray-300 [&>td]:p-2">
                                <td>{{$user->type_name}}</td>
                                <td>
                                    <div class="flex gap-1 justify-center">
                                        <x-phosphor-pencil-line-duotone class="w-5 text-gray-500 hover:text-black"/>
                                        <x-phosphor-trash-duotone class="w-5 text-gray-500 hover:text-error"/>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </x-ttcw.section>
        </div>
    </div>
</div>
