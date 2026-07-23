@extends('layouts.app')

@section('title', 'Print Rankings - ' . $contest->name)

@section('content')
<div class="container my-5">
    <div class="mb-4 d-print-none">
        <button class="btn btn-primary" onclick="window.print()">Print</button>
        <a href="{{ route('contests.settings', $contest) }}" class="btn btn-secondary">Back</a>
    </div>

    <div class="text-center mb-5">
        <h2>{{ $contest->name }}</h2>
        <h4>Final Rankings</h4>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-lg">
            <thead class="table-dark">
                <tr>
                    <th style="width: 15%;" class="text-center">Rank</th>
                    <th style="width: 50%;">Contestant</th>
                    <th style="width: 35%;" class="text-center">Final Score</th>
                </tr>
            </thead>
            <tbody>
                @forelse($contest->contestants as $idx => $contestant)
                    <tr>
                        <td class="text-center" style="font-size: 1.5rem;">
                            <strong>{{ $idx + 1 }}</strong>
                        </td>
                        <td style="font-size: 1.2rem;">
                            #{{ $contestant->number }} - {{ $contestant->name }}
                        </td>
                        <td class="text-center" style="font-size: 1.2rem;">
                            @php
                                $grandTotal = 0;
                                foreach($contest->exposures as $exp) {
                                    foreach($exp->criteria as $crit) {
                                        $scores = $contestant->scores()
                                            ->where('exposure_id', $exp->id)
                                            ->where('criterion_id', $crit->id)
                                            ->avg('value');
                                        if($scores) {
                                            $grandTotal += $scores * ($crit->percentage / 100);
                                        }
                                    }
                                }
                            @endphp
                            <strong>{{ $grandTotal > 0 ? number_format($grandTotal, 2) : '0.00' }}</strong>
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

    @if($contest->tabulator_name)
        <div class="text-center mt-5 pt-5">
            <p><strong>Tabulator: {{ $contest->tabulator_name }}</strong></p>
            <p>{{ now()->format('M d, Y') }}</p>
        </div>
    @endif
</div>

<style>
    @media print {
        .d-print-none { display: none !important; }
        body { font-size: 16px; }
        table { margin-top: 2rem; }
    }
</style>
@endsection
