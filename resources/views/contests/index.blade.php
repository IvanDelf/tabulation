@extends('layouts.app')

@section('title', 'Contests')

@section('content')
<div class="container my-5">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1>Contests</h1>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('contests.create') }}" class="btn btn-primary">New Contest</a>
        </div>
    </div>

    @if($contests->isEmpty())
        <div class="alert alert-info">
            No contests found. <a href="{{ route('contests.create') }}">Create one now</a>.
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Type</th>
                        <th>Judges</th>
                        <th>Contestants</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($contests as $contest)
                        <tr>
                            <td><strong>{{ $contest->name }}</strong></td>
                            <td>{{ ucfirst($contest->type) }}</td>
                            <td>{{ $contest->judge_count }}</td>
                            <td>{{ $contest->contestant_count }}</td>
                            <td>
                                @if($contest->completed)
                                    <span class="badge bg-secondary">Completed</span>
                                @elseif($contest->active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-warning">Setup</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('contests.settings', $contest) }}" class="btn btn-info">Settings</a>
                                    <a href="{{ route('contests.tabulate', $contest) }}" class="btn btn-primary">Tabulate</a>
                                    <a href="{{ route('contests.results', $contest) }}" class="btn btn-secondary">Results</a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
