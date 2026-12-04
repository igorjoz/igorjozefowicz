@if(isset($mediaProject['screenshot']))
    @php($screenshot = $mediaProject['screenshot'])
    <figure class="project-media">
        <img src="{{ $screenshot['src'] }}" alt="{{ $screenshot['alt'] }}" width="{{ $screenshot['width'] }}" height="{{ $screenshot['height'] }}" @if($lazyMedia) loading="lazy" @endif decoding="async">
        <figcaption>{{ $screenshot['caption'] }}</figcaption>
    </figure>
@else
    <div class="{{ $mediaClass }}">
        <img src="{{ $mediaProject['image'] }}" alt="{{ $lazyMedia ? '' : $mediaProject['imageAlt'] }}" width="640" height="360" @if($lazyMedia) loading="lazy" @endif>
    </div>
@endif
