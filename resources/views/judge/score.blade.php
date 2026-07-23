@extends('layouts.app')

@section('title', 'Judge Scoring - ' . ($exposure->name ?? 'Pending'))

@section('content')
<div class="container my-5">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1>Scoring Interface</h1>
            <p class="text-muted">
                Contest: <strong>{{ $contest->name }}</strong> | 
                Exposure: <strong>{{ $exposure->name ?? 'Not Available' }}</strong>
            </p>
        </div>
        <div class="col-md-4 text-end">
            <form action="{{ route('judge.logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="btn btn-outline-danger">Logout</button>
            </form>
        </div>
    </div>

    @if(!$exposure)
        <div class="alert alert-warning">
            No exposure is currently available for scoring. Please check back later.
        </div>
    @elseif($exposure->locked)
        <div class="alert alert-danger">
            This exposure is currently locked. Scoring is not available.
        </div>
    @else
    @if(!$exposure)
        <div class="alert alert-warning">
            No exposure is currently available for scoring. Please check back later.
        </div>
    @elseif($exposure->locked)
        <div class="alert alert-danger">
            This exposure is currently locked. Scoring is not available.
        </div>
    @else
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">{{ $exposure->name }} - Score Entry</h5>
            </div>
            <div class="card-body">
                @if($exposure->criteria->isEmpty())
                    <div class="alert alert-warning">
                        No scoring criteria have been defined for this exposure yet.
                    </div>
                @else
                    <form action="{{ route('judge.score.submit', $exposure) }}" method="POST">
                        @csrf

                        <div class="table-responsive">
                            <table class="table table-hover table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th>Contestant</th>
                                        @foreach($exposure->criteria as $criterion)
                                            <th class="text-center" style="width: 120px;">
                                                {{ $criterion->name }}<br>
                                                <small>({{ $criterion->min_score }}-{{ $criterion->max_score }})</small>
                                            </th>
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($contest->contestants as $contestant)
                                        <tr>
                                            <td>
                                                <strong>#{{ $contestant->number }}</strong><br>
                                                {{ $contestant->name }}
                                            </td>
                                            @foreach($exposure->criteria as $criterion)
                                                <td class="text-center">
                                                    <input 
                                                        type="number" 
                                                        class="form-control form-control-sm text-center" 
                                                        name="scores[{{ $contestant->id }}][{{ $criterion->id }}]" 
                                                        min="{{ $criterion->min_score }}"
                                                        max="{{ $criterion->max_score }}"
                                                        step="0.1"
                                                        placeholder="0"
                                                    >
                                                </td>
                                            @endforeach
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="100%" class="text-center text-muted py-4">No contestants available</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        @if(!$contest->contestants->isEmpty())
                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary btn-lg">Submit Scores</button>
                            </div>
                        @endif
                    </form>
                @endif
            </div>
        </div>
    @endif
    @endif
</div>
@endsection
