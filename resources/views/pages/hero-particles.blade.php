  <div class="hero-particles" aria-hidden="true">
    @foreach ([6, 15, 24, 34, 43, 52, 61, 72, 80, 89, 96] as $x)
      <i style="left:{{ $x }}%;animation-delay:-{{ ($loop->index * 7) % 17 }}s"></i>
    @endforeach
  </div>
