@if(isset($data) && is_array($data))
    @foreach($data as $item)
        <p>{{ $item }}</p>
    @endforeach
@else
    <p>No data available</p>
@endif
