@if($errors->any())
    <div role="alert" class="message form-message">
        <strong>{{ __('gallery.errors') }}</strong>
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
