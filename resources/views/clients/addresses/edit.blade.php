@extends('master')

@section('title', 'Edit Address')

@section('content')
    <div class="container mt-3">
    <h1 class="mb-4">Edit Address of {{ $client->name }}</h1>

        <form method="POST" action="{{ route('clients.addresses.update', [$client->id, $address->id]) }}">
            @csrf
            @method('PUT')

            <div class="form-group mb-4">
                <label for="name">Address Name</label>
                <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name"
                    value="{{ old('name', $address->name) }}" required>
                @error('name')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="form-group mb-4">
                <label for="address">Address</label>
                <input id="address" type="text" class="form-control @error('address') is-invalid @enderror"
                    name="address" value="{{ old('address', $address->address) }}" required>
                @error('address')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <a href="{{ route('clients.addresses.index', $client->id) }}" class="btn btn-secondary">Back</a>
            <button type="submit" class="btn btn-primary">Save</button>
        </form>
    </div>
@endsection
