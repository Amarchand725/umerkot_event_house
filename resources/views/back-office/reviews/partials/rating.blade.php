<div class="d-flex align-items-center gap-1" role="img" aria-label="{{ $rating }} out of 5 stars" title="{{ $rating }} out of 5 stars">
    @foreach(range(1, 5) as $star)
        <span aria-hidden="true" class="{{ $star <= $rating ? 'text-warning' : 'text-muted' }}" style="font-size:1.1rem;line-height:1;">★</span>
    @endforeach
</div>
