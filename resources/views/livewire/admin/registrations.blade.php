<x-ttc-westel-layout>
    <div class="flex">
        <div class="w-2/3 bg-blue-500 p-4 m-4">
            <div>
                <x-tmk.section
                    class="!p-0 mb-4 flex flex-col gap-2">
                    <div class="p-4 flex justify-between items-start gap-4">
                        <div class="relative w-64">
                            <x-input id="newGenre" type="text" placeholder="New genre"
                                     class="w-full shadow-md placeholder-gray-300"/>
                            <x-phosphor-arrows-clockwise
                                class="size-5 text-gray-200 absolute top-3 right-2 animate-spin"/>
                        </div>
                        <x-heroicon-o-information-circle
                            class="w-5 text-gray-400 cursor-help outline-0"/>
                    </div>
                    <x-input-error for="newGenre" class="m-4 -mt-4 w-full"/>
                    <div
                        style="display: none"
                        class="text-sky-900 bg-sky-50 border-t p-4">
                        <x-tmk.list type="ul" class="list-outside mx-4 text-sm">
                            <li>
                                <b>A new genre</b> can be added by typing in the input field and pressing <b>enter</b> or
                                <b>tab</b>. Press <b>escape</b> to undo.
                            </li>
                            <li>
                                <b>Edit a genre</b> by clicking the
                                <x-phosphor-pencil-line-duotone class="w-5 inline-block"/>
                                icon or by clicking on the genre name. Press <b>enter</b> to save, <b>escape</b> to undo.
                            </li>
                            <li>
                                Clicking the
                                <x-heroicon-o-information-circle class="w-5 inline-block"/>
                                icon will toggle this message on and off.
                            </li>
                        </x-tmk.list>
                    </div>
                </x-tmk.section>

                <x-tmk.section>
                    <table class="text-center w-full border border-gray-300">
                        <colgroup>
                            <col class="w-24">
                            <col class="w-24">
                            <col class="w-16">
                            <col class="w-max">
                        </colgroup>
                        <thead>
                        <tr class="bg-gray-100 text-gray-700 [&>th]:p-2">
                            <th role="button">
                                #
                            </th>
                            <th role="button">
{{--                                <x-tmk.logo class="size-6 fill-gray-200 w-full"/>--}}
                            </th>
                            <th></th>
                            <th class="text-left" role="button">
                                Genre
                            </th>
                        </tr>
                        </thead>
                        <tbody>

                        <tr class="border-t border-gray-300 [&>td]:p-2">
                            <td>...</td>
                            <td>...</td>
                            <td>

                                <div class="flex gap-1 justify-center [&>*]:cursor-pointer [&>*]:outline-0 [&>*]:transition">
                                    <x-phosphor-pencil-line-duotone
                                        class="w-5 text-gray-300 hover:text-green-600"/>
                                    <x-phosphor-trash-duotone
                                        class="w-5 text-gray-300 hover:text-red-600"/>
                                </div>
                            </td>
                            <td
                                class="text-left cursor-pointer">...
                            </td>
                        </tr>

                        </tbody>
                    </table>
                </x-tmk.section>
            </div>
        </div>
        <div class="w-1/3 bg-yellow-500 p-4 m-4">
            klassement
        </div>
    </div>
</x-ttc-westel-layout>
