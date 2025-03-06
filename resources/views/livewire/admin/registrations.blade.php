<x-ttc-westel-layout>
    <div class="flex">
        <div class="w-2/3 p-4">
            <div>
                <div>
                    <p class="font-bold text-xl pb-2">Entiteit</p>
                    <p class="font-bold text-lg text-gray-500 pb-4">Filters</p>
                    {{--Filters hier--}}
                </div>
                <x-ttcw.section>
                    <table class="text-center w-full">
                        <colgroup>
                            <col class="w-24">
                            <col class="w-24">
                            <col class="w-24">
                            <col class="w-max">
                            <col class="w-10">
                        </colgroup>
                        <thead>
                        <tr class="bg-gray-300 [&>th]:p-2">
                            <th>Attribuut1</th>
                            <th>Attribuut2</th>
                            <th>Attribuut3</th>
                            <th>Attribuut4</th>
                            <th>
                                <a href="">
                                    <x-phosphor-plus-circle class="w-6 text-green-500"/>
                                </a>
                            </th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr class="border-t border-gray-300 [&>td]:p-2">
                            <td>...</td>
                            <td>...</td>
                            <td>
                                <div class="flex gap-1 justify-center">
                                    <x-phosphor-pencil-line-duotone class="w-5 text-gray-300 hover:text-green-600"/>
                                    <x-phosphor-trash-duotone class="w-5 text-gray-300 hover:text-red-600"/>
                                </div>
                            </td>
                            <td class="text-left cursor-pointer">...</td>
                        </tr>
                        </tbody>
                    </table>
                </x-ttcw.section>
            </div>
        </div>
        <div class="w-1/3 bg-yellow-500 p-4 m-4">
            klassement
        </div>
    </div>
</x-ttc-westel-layout>
