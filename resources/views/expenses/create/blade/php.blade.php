@extends('layouts.app')

@section('content')
<h1>Add Expense</h1>

<form action="{{ route('expenses.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <select name="category_id" class="form-control" required>
            <option value="">Select Category</option>
            @foreach($categories as $cat)
            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <input type="number" name="amount" class="form-control" placeholder="Amount" required>
    </div>
    <button class="btn btn-success">Add Expense</button>
</form>

@endsection
