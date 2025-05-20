{{--Senne Fabri - R0987051--}}
<div class="w-10 h-10 rounded-full flex items-center justify-center bg-gray-200 text-gray-700">
    @if ($profilePhotoUrl)
        <img src="{{ $profilePhotoUrl }}" alt="{{ $user->first_name }}" class="w-full h-full rounded-full object-cover">
    @else
        <span class="text-lg font-bold">{{ $initials }}</span>
    @endif
</div>
