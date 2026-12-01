@props(['photos'=>[]])
<div class="photo-lightbox-gallery" data-photo-gallery>
  @foreach($photos as $photo)
    @php($src=$photo['src']??null)
    @if(is_string($src))<button type="button" class="photo-lightbox-thumb" data-photo-open data-src="{{ $src }}" data-alt="{{ $photo['alt']??$photo['name']??'Inspection evidence' }}"><img src="{{ $src }}" alt=""><span>{{ $photo['name']??'Inspection evidence' }}</span></button>@endif
  @endforeach
  @if($photos)<dialog class="photo-lightbox-dialog" aria-labelledby="photo-lightbox-title" data-photo-dialog><div><h2 id="photo-lightbox-title">Inspection evidence</h2><button type="button" class="ui-button ui-button--outline" data-photo-close>Close</button></div><img data-photo-full alt=""></dialog>
  <script>(()=>{document.querySelectorAll('[data-photo-gallery]:not([data-ready])').forEach(g=>{g.dataset.ready='1';const d=g.querySelector('[data-photo-dialog]'),img=g.querySelector('[data-photo-full]');g.querySelectorAll('[data-photo-open]').forEach(b=>b.addEventListener('click',()=>{img.src=b.dataset.src;img.alt=b.dataset.alt||'Inspection evidence';d.showModal()}));g.querySelector('[data-photo-close]')?.addEventListener('click',()=>d.close());d.addEventListener('click',e=>{if(e.target===d)d.close()})})})();</script>@endif
</div>
