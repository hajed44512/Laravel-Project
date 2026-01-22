@extends('layouts.app')

@section('content')
<h1>Categories</h1>

<form action="{{ route('categories.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <input type="text" name="name" class="form-control" placeholder="Category Name" required>
    </div>
    <div class="mb-3">
        <input type="number" name="expected_amount" class="form-control" placeholder="Expected Amount" required>
    </div>
    <button class="btn btn-success">Add Category</button>
</form>

<hr>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Name</th>
            <th>Expected Amount</th>
            <th>Spent</th>
            <th>Remaining</th>
        </tr>
    </thead>
    <tbody>
        @foreach($categories as $cat)
        @php
            $spent = $cat->expenses->sum('amount');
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

@endsection
