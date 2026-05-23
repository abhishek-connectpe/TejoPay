<x-mail::layout>
    {{-- Header --}}
    <x-slot:header>
        <x-mail::header :url="env('APP_USERAPP_URL')">
            <img src="{{asset('img/rafifintech_logo_new.png')}}" style="width: 100px;" alt="{{ config('app.name') }}">
        </x-mail::header>
    </x-slot:header>

    {{-- Body --}}
    {{ $slot }}

    {{-- Subcopy --}}
    @isset($subcopy)
    <x-slot:subcopy>
        <x-mail::subcopy>
            {{ $subcopy }}
        </x-mail::subcopy>
    </x-slot:subcopy>
    @endisset

    {{-- Footer --}}
    <x-slot:footer>
        <x-mail::footer>
            © {{ date('Y') }} {{ config('app.name') }}. @lang('All rights reserved.')
        </x-mail::footer>
    </x-slot:footer>
</x-mail::layout>