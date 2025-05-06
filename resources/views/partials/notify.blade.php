
<link rel="stylesheet" href="{{ asset('assets/plugins/toastr/toastr.min.css') }}">
<script src="{{ asset('assets/plugins/toastr/toastr.min.js') }}"></script>

{{-- common notify --}}
<script>
    toastr.options.timeOut = 10000;
    @if(Session::has('msg'))
        var type = "{{ Session::get('msg')[0] }}"
        switch (type) {
            case 'info':
                toastr.info("{{ Session::get('msg')[1] }}");
                break;
            case 'success':
                toastr.success("{{ Session::get('msg')[1] }}");
                break;
            case 'warning':
                toastr.warning("{{ Session::get('msg')[1] }}");
                break;
            case 'error':
                toastr.error("{{ Session::get('msg')[1] }}");
                break;
        }
    @endif
</script>


{{-- error notify  --}}
@if ($errors->any())
    @php
        $collection = collect($errors->all());
        $errors = $collection->unique();
    @endphp
    
    @foreach ($errors as $error)
    <script>
        toastr.error("{{ __($error) }}");
    </script>
    @endforeach

@endif





{{-- <link rel="stylesheet" href="{{ asset('assets/css/iziToast.min.css') }}">
<script src="{{ asset('assets/js/iziToast.min.js') }}"></script>
@if(session()->has('notify'))
    @foreach(session('notify') as $msg)
        <script> 
            "use strict";
            iziToast.{{ $msg[0] }}({message:"{{ __($msg[1]) }}", position: "topRight"}); 
        </script>
    @endforeach
@endif

@if ($errors->any())
    @php
        $collection = collect($errors->all());
        $errors = $collection->unique();
    @endphp

    <script>
        "use strict";
        @foreach ($errors as $error)
        iziToast.error({
            message: '{{ __($error) }}',
            position: "topRight"
        });
        @endforeach
    </script>

@endif
<script>
"use strict";
    function notify(status,message) {
        iziToast[status]({
            message: message,
            position: "topRight"
        });
    }
</script>
 --}}
