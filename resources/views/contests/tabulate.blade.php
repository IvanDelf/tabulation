@extends('layouts.app')

@section('title', 'Tabulation - ' . $contest->name)

@section('content')
<div class="container my-5">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1>Tabulation - {{ $contest->name }}</h1>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('contests.settings', $contest) }}" class="btn btn-secondary">Back to Settings</a>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col">
            <div class="btn-group" role="group">
                <a href="{{ route('contests.tabulate', $contest) }}" class="btn btn-primary">Tabulate</a>
                <a href="{{ route('contests.results', $contest) }}" class="btn btn-outline-primary">Results</a>
                <a href="{{ route('contests.printScores', $contest) }}" class="btn btn-outline-secondary">Print Scores</a>
            </div>
        </div>
    </div>

    @forelse($contest->exposures as $exposure)
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">{{ $exposure->name }} (Round {{ $exposure->order }})</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-sm mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Contestant</th>
                            @foreach($exposure->criteria as $criterion)
                                <th class="text-center">{{ $criterion->name }}</th>
                            @endforeach
                            <th class="text-center">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($contest->contestants as $contestant)
                            <tr>
                                <td>
                                    <strong>#{{ $contestant->number }}</strong> {{ $contestant->name }}
                                </td>
                                @foreach($exposure->criteria as $criterion)
                                    <td class="text-center">
                                        @php
                                            $scores = $contestant->scores()
                                                ->where('exposure_id', $exposure->id)
                                                ->where('criterion_id', $criterion->id)
                                                ->get();
                                            $avg = $scores->count() > 0 ? $scores->avg('value') : null;
                                        @endphp
                                        {{ $avg ? number_format($avg, 2) : '-' }}
                                    </td>
                                @endforeach
                                <td class="text-center">
                                    @php
                                        $total = 0;
                                        foreach($exposure->criteria as $crit) {
                                            $scores = $contestant->scores()
                                                ->where('exposure_id', $exposure->id)
                                                ->where('criterion_id', $crit->id)
                                                ->avg('value');
                                            if($scores) {
                                                $total += $scores * ($crit->percentage / 100);
                                            }
                                        }
                                    @endphp
                                    <strong>{{ $total > 0 ? number_format($total, 2) : '-' }}</strong>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="100%" class="text-center text-muted py-4">No contestants</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @empty
        <div class="alert alert-info">No exposures configured yet.</div>
    @endforelse
</div>
@endsection
