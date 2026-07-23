@extends('layouts.app')

@section('title', 'Judge Login')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <h3>Judge Portal</h3>
                        <p class="text-muted">Enter your access code to begin scoring</p>
                    </div>

                    <form action="{{ route('judge.login') }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <label for="access_code" class="form-label">Access Code</label>
                            <input type="password" class="form-control form-control-lg @error('access_code') is-invalid @enderror" id="access_code" name="access_code" placeholder="Enter your access code" autofocus required>
                            @error('access_code')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg w-100">Login</button>
                    </form>
                </div>
            </div>

            <div class="text-center mt-4 text-muted">
                <p><small>You will receive an access code from the organizers.</small></p>
            </div>
        </div>
    </div>
</div>
@endsection
