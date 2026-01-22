@extends('layouts.app')

@section('content')
<h1>Incomes</h1>

<form action="{{ route('incomes.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <input type="text" name="source" class="form-control" placeholder="Income Source" required>
    </div>
    <div class="mb-3">
        <input type="number" name="amount" class="form-control" placeholder="Amount" required>
    </div>
    <button class="btn btn-success">Add Income</button>
</form>

<hr>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Source</th>
            <th>Amount</th>
        </tr>
    </thead>
    <tbody>
        @foreach($incomes as $income)
        <tr>
            <td>{{ $income->source }}</td>
            <td>{{ $income->amount }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
