@extends('layouts.app')

@section('content')
<h1>Dashboard - {{ now()->format('F Y') }}</h1>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Category</th>
            <th>Expected</th>
            <th>Spent</th>
            <th>Remaining</th>
        </tr>
    </thead>
    <tbody>
        @foreach($categories as $cat)
        @php
            $spent = $cat->expenses_sum_amount ?? 0;
            $remaining = $cat->expected_amount - $spent;
        @endphp
        <tr>
            <td>{{ $cat->name }}</td>
            <td>{{ $cat->expected_amount }}</td>
            <td>{{ $spent }}</td>
            <td>{{ $remaining }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<form action="{{ url('ai-optimize') }}" method="POST">
    @csrf
    <button class="btn btn-primary">Optimize Budget with AI</button>
</form>


@endsection
