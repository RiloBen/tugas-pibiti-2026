@extends('layouts.app')

@section('content')
<x-card>
    <p>
        {{ $note['id'] }}
    </p>
    <h2>
        {{ $note['title'] }}
    </h2>
    <p>
        {{ $note['content'] }}
    </p>
</x-card>
@endsection