@extends('layouts.app')

@section('title', 'Create Contest')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="mb-0">Create New Contest</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('contests.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label">Contest Name *</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required>
                            @error('name')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="type" class="form-label">Contest Type *</label>
                            <select class="form-select @error('type') is-invalid @enderror" id="type" name="type" required>
                                <option value="">-- Select Type --</option>
                                <option value="single" {{ old('type') === 'single' ? 'selected' : '' }}>Single</option>
                                <option value="double" {{ old('type') === 'double' ? 'selected' : '' }}>Double (Male/Female)</option>
                                <option value="group" {{ old('type') === 'group' ? 'selected' : '' }}>Group</option>
                            </select>
                            @error('type')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="num_judges" class="form-label">Number of Judges *</label>
                                    <input type="number" class="form-control @error('num_judges') is-invalid @enderror" id="num_judges" name="num_judges" value="{{ old('num_judges', 5) }}" min="1" required>
                                    @error('num_judges')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="num_contestants" class="form-label">Number of Contestants *</label>
                                    <input type="number" class="form-control @error('num_contestants') is-invalid @enderror" id="num_contestants" name="num_contestants" value="{{ old('num_contestants', 10) }}" min="1" required>
                                    @error('num_contestants')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="tabulator_name" class="form-label">Tabulator Name</label>
                            <input type="text" class="form-control @error('tabulator_name') is-invalid @enderror" id="tabulator_name" name="tabulator_name" value="{{ old('tabulator_name') }}">
                            @error('tabulator_name')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="logo" class="form-label">Contest Logo</label>
                                    <input type="file" class="form-control @error('logo') is-invalid @enderror" id="logo" name="logo" accept="image/*">
                                    @error('logo')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="pageant_logo" class="form-label">Pageant Logo</label>
                                    <input type="file" class="form-control @error('pageant_logo') is-invalid @enderror" id="pageant_logo" name="pageant_logo" accept="image/*">
                                    @error('pageant_logo')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Create Contest</button>
                            <a href="{{ route('contests.index') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
