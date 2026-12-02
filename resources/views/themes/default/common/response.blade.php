@php
    $notificationTypes = ['success', 'error', 'info', 'warning'];
@endphp
@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@php
    $notificationTypes = ['success', 'error', 'info', 'warning'];
@endphp

@foreach ($notificationTypes as $type)
    @if (Session::get($type) === true)
        @php
            $messages = Session::get('message');
        @endphp

        @foreach ((array) $messages as $item)
            <script>
                toastr.{{ $type }}(@json($item));
            </script>
        @endforeach
    @endif
@endforeach

<script>
    function ajax_response(response) {
        const notificationTypes = ['success', 'error', 'info', 'warning'];
        notificationTypes.forEach(function(type) {
            if (response[type]) {
                if (Array.isArray(response.message)) {
                    response.message.forEach(function(msg) {
                        toastr[type](msg);
                    });
                } else {
                    toastr[type](response.message);
                }
            }
        });
    }
</script>