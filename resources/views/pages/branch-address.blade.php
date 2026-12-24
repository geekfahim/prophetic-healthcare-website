<strong>{{ $branch['name'][$locale] }}</strong>
<p>{{ $branch['address'][$locale] }}</p>
<a href="https://www.google.com/maps/search/?api=1&amp;query={{ rawurlencode($branch['address']['en'].', Bangladesh') }}" target="_blank" rel="noopener">{{ __('contact.map') }} ↗</a>
