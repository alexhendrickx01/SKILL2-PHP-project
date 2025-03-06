<x-ttc-westel-layout>
    <div class="flex">
        <div class="w-2/3 p-4">
            <div>
                <div>
                    <p class="font-bold text-xl pb-2">Inschrijvingen</p>
                    <div class="mb-4">
                        {{--Filters hier--}}
                    </div>
                </div>
                <x-ttcw.section>
                    <table class="text-center w-full">
                        <colgroup>
                            <col class="w-24">
                            <col class="w-24">
                            <col class="w-24">
                            <col class="w-max">
                            <col class="w-16">
                        </colgroup>
                        <thead>
                        <tr class="bg-gray-200 [&>th]:p-2">
                            <th>Attribuut1</th>
                            <th>Attribuut2</th>
                            <th>Attribuut3</th>
                            <th>Attribuut4</th>
                            <th class="text-center">
                                <a href="" class="flex justify-center">
                                    <x-phosphor-plus-circle class="w-6 text-gray-500 hover:text-success"/>
                                </a>
                            </th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr class="border-t border-gray-300 [&>td]:p-2">
                            <td>...</td>
                            <td>...</td>
                            <td>...</td>
                            <td>...</td>
                            <td>
                                <div class="flex gap-1 justify-center">
                                    <x-phosphor-pencil-line-duotone class="w-5 text-gray-500 hover:text-black"/>
                                    <x-phosphor-trash-duotone class="w-5 text-gray-500 hover:text-error"/>
                                </div>
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </x-ttcw.section>
            </div>
        </div>
        <div class="w-1/3 p-4">
            <div>
                <div>
                    <p class="font-bold text-xl pb-2">Inschrijvingen</p>
                    <div class="mb-4">
                        {{--Filters hier--}}
                    </div>
                </div>
                <x-ttcw.section>
                    <table class="text-center w-full">
                        <colgroup>
                            <col class="w-24">
                            <col class="w-24">
                            <col class="w-24">
                            <col class="w-max">
                            <col class="w-16">
                        </colgroup>
                        <thead>
                        <tr class="bg-gray-200 [&>th]:p-2">
                            <th>Attribuut1</th>
                            <th>Attribuut2</th>
                            <th>Attribuut3</th>
                            <th>Attribuut4</th>
                            <th class="text-center">
                                <a href="" class="flex justify-center">
                                    <x-phosphor-plus-circle class="w-6 text-gray-500 hover:text-success"/>
                                </a>
                            </th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr class="border-t border-gray-300 [&>td]:p-2">
                            <td>...</td>
                            <td>...</td>
                            <td>...</td>
                            <td>...</td>
                            <td>
                                <div class="flex gap-1 justify-center">
                                    <x-phosphor-pencil-line-duotone class="w-5 text-gray-500 hover:text-black"/>
                                    <x-phosphor-trash-duotone class="w-5 text-gray-500 hover:text-error"/>
                                </div>
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </x-ttcw.section>
            </div>
        </div>
    </div>
</x-ttc-westel-layout>
