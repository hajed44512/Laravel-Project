@extends('layouts.app')

@section('content')
<h1>AI Budget Suggestions</h1>

<pre>{{ $suggestions }}</pre>

<a href="{{ url('/') }}" class="btn btn-primary mt-3">Back to Dashboard</a>
@endsection
