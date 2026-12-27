<strong>{{ $branch['name'][$locale] }}</strong>
<p>{{ $branch['address'][$locale] }}</p>
@php($mapUrl = $branch['map_url'] ?? 'https://www.google.com/maps/search/?api=1&query='.rawurlencode($branch['address']['en'].', Bangladesh'))
<a href="{{ $mapUrl }}" target="_blank" rel="noopener">{{ $copy('contact.map') }} ↗</a>
