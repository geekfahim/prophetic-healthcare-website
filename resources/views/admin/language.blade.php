@php($other = app()->getLocale() === 'bn' ? 'en' : 'bn')
<a class="text-reset" lang="{{ $other }}" href="{{ route(request()->route()->getName(), request()->route()->parameters() + ['lang' => $other]) }}">
    {{ $other === 'bn' ? 'বাংলা' : 'English' }}
</a>
