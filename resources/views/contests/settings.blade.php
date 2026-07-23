@extends('layouts.app')

@section('title', 'Contest Settings - ' . $contest->name)

@section('content')
<div class="container my-5">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1>{{ $contest->name }}</h1>
            <p class="text-muted">Type: <strong>{{ ucfirst($contest->type) }}</strong></p>
        </div>
        <div class="col-md-4 text-end">
            @if(!$contest->active)
                <form action="{{ route('contests.activate', $contest) }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn btn-success">Activate Contest</button>
                </form>
            @endif
            @if($contest->active && !$contest->completed)
                <form action="{{ route('contests.complete', $contest) }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn btn-warning">Mark as Completed</button>
                </form>
            @endif
            <a href="{{ route('contests.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>

    <!-- Tabs for different sections -->
    <ul class="nav nav-tabs mb-4" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="settings-tab" data-bs-toggle="tab" data-bs-target="#settings" type="button" role="tab">Settings</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="contestants-tab" data-bs-toggle="tab" data-bs-target="#contestants" type="button" role="tab">Contestants</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="judges-tab" data-bs-toggle="tab" data-bs-target="#judges" type="button" role="tab">Judges</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="exposures-tab" data-bs-toggle="tab" data-bs-target="#exposures" type="button" role="tab">Exposures</button>
        </li>
    </ul>

    <div class="tab-content">
        <!-- Settings Tab -->
        <div class="tab-pane fade show active" id="settings" role="tabpanel">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Contest Settings</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('contests.update', $contest) }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label">Contest Name</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ $contest->name }}" required>
                            @error('name')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="type" class="form-label">Contest Type</label>
                            <select class="form-select @error('type') is-invalid @enderror" id="type" name="type" required>
                                <option value="single" {{ $contest->type === 'single' ? 'selected' : '' }}>Single</option>
                                <option value="double" {{ $contest->type === 'double' ? 'selected' : '' }}>Double</option>
                                <option value="group" {{ $contest->type === 'group' ? 'selected' : '' }}>Group</option>
                            </select>
                            @error('type')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="num_judges" class="form-label">Number of Judges</label>
                                    <input type="number" class="form-control @error('num_judges') is-invalid @enderror" id="num_judges" name="num_judges" value="{{ $contest->judge_count }}" min="1" required>
                                    @error('num_judges')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="num_contestants" class="form-label">Number of Contestants</label>
                                    <input type="number" class="form-control @error('num_contestants') is-invalid @enderror" id="num_contestants" name="num_contestants" value="{{ $contest->contestant_count }}" min="1" required>
                                    @error('num_contestants')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="tabulator_name" class="form-label">Tabulator Name</label>
                            <input type="text" class="form-control" id="tabulator_name" name="tabulator_name" value="{{ $contest->tabulator_name }}">
                        </div>

                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Contestants Tab -->
        <div class="tab-pane fade" id="contestants" role="tabpanel">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Add Contestant</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('contests.contestants.store', $contest) }}" method="POST">
                        @csrf

                        <div class="row">
                            <div class="col-md-2">
                                <div class="mb-3">
                                    <label for="number" class="form-label">Number</label>
                                    <input type="number" class="form-control" id="number" name="number" required>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Name</label>
                                    <input type="text" class="form-control" id="name" name="name" required>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="mb-3">
                                    <label for="team_name" class="form-label">Team Name</label>
                                    <input type="text" class="form-control" id="team_name" name="team_name">
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-success">Add Contestant</button>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Contestants List</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Number</th>
                                <th>Name</th>
                                <th>Team</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($contest->contestants as $contestant)
                                <tr>
                                    <td>{{ $contestant->number }}</td>
                                    <td>{{ $contestant->name }}</td>
                                    <td>{{ $contestant->team_name ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-4">No contestants yet</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Judges Tab -->
        <div class="tab-pane fade" id="judges" role="tabpanel">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Add Judge</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('contests.judges.store', $contest) }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="access_code" class="form-label">Access Code</label>
                            <input type="text" class="form-control @error('access_code') is-invalid @enderror" id="access_code" name="access_code" placeholder="e.g., JUDGE001" required>
                            @error('access_code')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-success">Add Judge</button>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Judges List</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Access Code</th>
                                <th>Created At</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($contest->judges as $judge)
                                <tr>
                                    <td><code>{{ $judge->access_code }}</code></td>
                                    <td>{{ $judge->created_at->format('M d, Y H:i') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="text-center text-muted py-4">No judges yet</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Exposures Tab -->
        <div class="tab-pane fade" id="exposures" role="tabpanel">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Add Exposure</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('contests.exposures.store', $contest) }}" method="POST">
                        @csrf

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Exposure Name</label>
                                    <input type="text" class="form-control" id="name" name="name" placeholder="e.g., Swimwear" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="order" class="form-label">Order</label>
                                    <input type="number" class="form-control" id="order" name="order" value="{{ $contest->exposures->count() + 1 }}" required>
                                </div>
                            </div>
                        </div>

                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="is_final" name="is_final">
                            <label class="form-check-label" for="is_final">
                                This is a Final Round
                            </label>
                        </div>

                        <button type="submit" class="btn btn-success">Add Exposure</button>
                    </form>
                </div>
            </div>

            @foreach($contest->exposures as $exposure)
                <div class="card mb-3">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">{{ $exposure->name }} (Round {{ $exposure->order }})</h5>
                        <div>
                            <span class="badge {{ $exposure->locked ? 'bg-danger' : 'bg-success' }}">
                                {{ $exposure->locked ? 'Locked' : 'Open' }}
                            </span>
                            <form action="{{ route('contests.exposures.toggleLock', [$contest, $exposure]) }}" method="POST" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn btn-sm {{ $exposure->locked ? 'btn-success' : 'btn-warning' }}">
                                    {{ $exposure->locked ? 'Unlock' : 'Lock' }}
                                </button>
                            </form>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-sm mb-0">
                            <thead>
                                <tr>
                                    <th>Criterion</th>
                                    <th>Percentage</th>
                                    <th>Min/Max Score</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($exposure->criteria as $criterion)
                                    <tr>
                                        <td>{{ $criterion->name }}</td>
                                        <td>{{ $criterion->percentage }}%</td>
                                        <td>{{ $criterion->min_score }} - {{ $criterion->max_score }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-3">No criteria added yet</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer">
                        <form action="{{ route('contests.exposures.criteria.store', [$contest, $exposure]) }}" method="POST" class="row g-2">
                            @csrf

                            <div class="col-md-3">
                                <input type="text" class="form-control form-control-sm" name="name" placeholder="Criterion name" required>
                            </div>
                            <div class="col-md-2">
                                <input type="number" class="form-control form-control-sm" name="percentage" placeholder="%" min="0" max="100" step="0.1" required>
                            </div>
                            <div class="col-md-2">
                                <input type="number" class="form-control form-control-sm" name="min_score" placeholder="Min" step="0.1" required>
                            </div>
                            <div class="col-md-2">
                                <input type="number" class="form-control form-control-sm" name="max_score" placeholder="Max" step="0.1" required>
                            </div>
                            <input type="hidden" name="sort_order" value="{{ $exposure->criteria->count() + 1 }}">
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-sm btn-primary">Add Criterion</button>
                            </div>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="mt-4">
        <a href="{{ route('contests.tabulate', $contest) }}" class="btn btn-primary">Go to Tabulation</a>
        <a href="{{ route('contests.results', $contest) }}" class="btn btn-info">View Results</a>
    </div>
</div>
@endsection
