@extends('layouts.app')

@section('title', 'Print Results - ' . $contest->name)

@section('content')
<div class="container my-5">
    <div class="mb-4 d-print-none">
        <button class="btn btn-primary" onclick="window.print()">Print</button>
        <a href="{{ route('contests.settings', $contest) }}" class="btn btn-secondary">Back</a>
    </div>

    <div class="text-center mb-4">
        <h2>{{ $contest->name }}</h2>
        <h4>Results Report</h4>
    </div>

    @forelse($contest->exposures as $exposure)
        <div class="page-break mb-5">
            <h4>{{ $exposure->name }} - Results</h4>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Rank</th>
                            <th>Contestant</th>
                            @foreach($exposure->criteria as $criterion)
                                <th class="text-center">{{ $criterion->name }}</th>
                            @endforeach
                            <th class="text-center">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($contest->contestants as $idx => $contestant)
                            <tr>
                                <td>{{ $idx + 1 }}</td>
                                <td>#{{ $contestant->number }} - {{ $contestant->name }}</td>
                                @foreach($exposure->criteria as $criterion)
                                    <td class="text-center">
                                        @php
                                            $scores = $contestant->scores()
                                                ->where('exposure_id', $exposure->id)
                                                ->where('criterion_id', $criterion->id)
                                                ->avg('value');
                                            echo $scores ? number_format($scores, 2) : '-';
                                        @endphp
                                    </td>
                                @endforeach
                                <td class="text-center">
                                    <strong>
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
                                            echo $total > 0 ? number_format($total, 2) : '-';
                                        @endphp
                                    </strong>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="100%" class="text-center text-muted">No contestants</td>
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

<style>
    @media print {
        .d-print-none { display: none !important; }
        .page-break { page-break-after: always; }
    }
</style>
@endsection
