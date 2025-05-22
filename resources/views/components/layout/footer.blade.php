<footer class="w-full mx-auto p-4 text-sm border-t bg-white">
    <div class="flex flex-col md:flex-row items-center max-w-6xl mx-auto text-center gap-4">
        {{-- Links: projectinfo --}}
        <div class="flex-1 text-left text-gray-600 text-xs">
            <p class="mb-1">
                <strong>Gemaakt door team MCL-B</strong> voor klant <strong>Michaël Cloots</strong>.
            </p>
            <p>
                Ontwikkelaar: {{ $developer }}
                @php
                    $footerName = match($showName) {
                        1 => 'Alex Hendrickx - R0892196',
                        2 => 'Senne Fabri - R0987051',
                        default => null,
                    };
                @endphp

                @if ($footerName)
                    {{ $footerName }}
                @endif
            </p>

        </div>

        {{-- Midden: logo --}}
        <div class="flex justify-center items-center text-center space-x-2 my-2">
            <div>
                <x-ttcw.logo class="w-8 h-8"/>
            </div>
            <a class="font-medium text-lg">
                TTC Westel
            </a>
        </div>

        {{-- Rechts: socials --}}
        <div class="flex-1 flex justify-end space-x-4 text-gray-500">
            <a href="https://www.facebook.com/ttcwestel" target="_blank" class="text-gray-500 hover:text-gray-700 w-4">
                <x-bi-facebook class="w-full"/>
            </a>
            <a href="https://ttcwestel.wordpress.com/" target="_blank"
               class="text-gray-500 hover:text-gray-700 w-4 h-4">
                <x-bi-globe class="w-full h-full"/>
            </a>
        </div>
    </div>
</footer>
