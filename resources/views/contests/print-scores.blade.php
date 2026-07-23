@extends('layouts.app')

@section('title', 'Print Scores - ' . $contest->name)

@section('content')
<div class="container my-5">
    <div class="mb-4 d-print-none">
        <button class="btn btn-primary" onclick="window.print()">Print</button>
        <a href="{{ route('contests.settings', $contest) }}" class="btn btn-secondary">Back</a>
    </div>

    <div class="text-center mb-4">
        <h2>{{ $contest->name }}</h2>
        <h4>Score Sheet</h4>
    </div>

    @forelse($contest->exposures as $exposure)
        <div class="page-break mb-5">
            <h4>{{ $exposure->name }}</h4>
            <div class="table-responsive">
                <table class="table table-bordered table-sm">
                    <thead>
                        <tr>
                            <th>Contestant</th>
                            @foreach($contest->judges as $judge)
                                <th class="text-center">Judge {{ $loop->iteration }}</th>
                            @endforeach
                            <th class="text-center">Average</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($contest->contestants as $contestant)
                            <tr>
                                <td>#{{ $contestant->number }} - {{ $contestant->name }}</td>
                                @foreach($contest->judges as $judge)
                                    <td class="text-center">
                                        @php
                                            $judgeScore = $contestant->scores()
                                                ->where('exposure_id', $exposure->id)
                                                ->where('judge_id', $judge->id)
                                                ->first();
                                            
                                            if($judgeScore) {
                                                // Calculate average from all criteria for this judge
                                                $scores = $contestant->scores()
                                                    ->where('exposure_id', $exposure->id)
                                                    ->where('judge_id', $judge->id)
                                                    ->avg('value');
                                                echo number_format($scores, 2);
                                            }
                                        @endphp
                                    </td>
                                @endforeach
                                <td class="text-center">
                                    <strong>
                                        @php
                                            $avgAll = $contestant->scores()
                                                ->where('exposure_id', $exposure->id)
                                                ->avg('value');
                                            echo $avgAll ? number_format($avgAll, 2) : '-';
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
