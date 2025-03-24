 <div class="flex">
     <div class="w-4/5 p-4">
         <div>
             <div>
                 <p class="font-bold text-xl pb-2">Inschrijvingen</p>
                 <div class="mb-4">
                     {{--Filters hier--}}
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
                             <col class="w-36">
                             <col class="w-36">
                             <col class="w-36">
                             <col class="w-36">
                             <col class="w-36">
                             <col class="w-16">
                         </colgroup>
                         <thead class="sticky top-0">
                         <tr class="bg-gray-200 [&>th]:p-2">
                             <th class="text-left">Email</th>
                             <th>Seizoen</th>
                             <th>Type</th>
                             <th>Inschrijfdatum</th>
                             <th>Betaaldatum</th>
                             <th>Goedkeurdatum</th>
                             <th>Klassement</th>
                             <th class="text-center">
                                 <a href="" class="flex justify-center">
                                     <x-phosphor-plus-circle class="w-6 text-gray-500 hover:text-success"/>
                                 </a>
                             </th>
                         </tr>
                         </thead>
                         <tbody>
                         @foreach($registrations as $registration)
                             <tr class="border-t border-gray-300 [&>td]:p-2">
                                 <td class="text-left font-semibold">{{ $registration->user->email }}</td>
                                 <td>{{ $registration->season->year }}</td>
                                 <td>{{ $registration->season_type->name }}</td>
                                 <td>{{ $registration->registration_date }}</td>
                                 <td>{{ $registration->payment_date }}</td>
                                 <td>{{ $registration->approval_date }}</td>
                                 <td>{{ $registration->ranking->name }}</td>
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
     <div class="w-1/5 p-4">
         <div>
             <div>
                 <p class="font-bold text-xl pb-2">Klassementen</p>
                 <div class="mb-4">
                     {{--Filters hier--}}
                 </div>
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
                         @foreach($rankings as $ranking)
                             <tr class="border-t border-gray-300 [&>td]:p-2">
                                 <td>{{ $ranking->name }}</td>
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
