@extends('layouts.app')

@section('title', 'Results - ' . $contest->name)

@section('content')
<div class="container my-5">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1>Results - {{ $contest->name }}</h1>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('contests.settings', $contest) }}" class="btn btn-secondary">Back to Settings</a>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col">
            <div class="btn-group" role="group">
                <a href="{{ route('contests.tabulate', $contest) }}" class="btn btn-outline-primary">Tabulate</a>
                <a href="{{ route('contests.results', $contest) }}" class="btn btn-primary">Results</a>
                <a href="{{ route('contests.printRankings', $contest) }}" class="btn btn-outline-secondary">Print Rankings</a>
            </div>
        </div>
    </div>

    @forelse($contest->exposures as $exposure)
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">{{ $exposure->name }} (Round {{ $exposure->order }})</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Rank</th>
                            <th>Contestant</th>
                            <th class="text-end">Score</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($contest->contestants as $idx => $contestant)
                            <tr>
                                <td>{{ $idx + 1 }}</td>
                                <td>#{{ $contestant->number }} - {{ $contestant->name }}</td>
                                <td class="text-end">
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
                                    <strong>{{ $total > 0 ? number_format($total, 2) : '0.00' }}</strong>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">No contestants</td>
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
