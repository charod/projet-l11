@foreach($donations as $donation)
    <div class="col-6 col-md-4 col-lg-3 donation-item mb-4">
        @include('partials.donation-card', ['donation' => $donation])
    </div>
@endforeach