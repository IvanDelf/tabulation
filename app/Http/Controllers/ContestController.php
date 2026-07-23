<?php

namespace App\Http\Controllers;

use App\Models\Contest;
use App\Models\Exposure;
use App\Models\Criterion;
use App\Models\Contestant;
use App\Models\Judge;
use App\Models\Score;
use Illuminate\Http\Request;

class ContestController extends Controller
{
    public function index()
    {
        $contests = Contest::all();
        return view('contests.index', compact('contests'));
    }

    public function create()
    {
        return view('contests.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:single,double,group',
            'num_judges' => 'required|integer|min:1',
            'num_contestants' => 'required|integer|min:1',
            'tabulator_name' => 'nullable|string|max:255',
            'logo' => 'nullable|image|max:2048',
            'pageant_logo' => 'nullable|image|max:2048',
        ]);

        $contest = Contest::create([
            'name' => $validated['name'],
            'type' => $validated['type'],
            'judge_count' => $validated['num_judges'],
            'contestant_count' => $validated['num_contestants'],
            'tabulator_name' => $validated['tabulator_name'] ?? null,
        ]);

        return redirect()->route('contests.settings', $contest)->with('success', 'Contest created successfully.');
    }

    public function settings(Contest $contest)
    {
        $contest->load('exposures.criteria', 'contestants', 'judges');
        return view('contests.settings', compact('contest'));
    }

    public function update(Request $request, Contest $contest)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:single,double,group',
            'num_judges' => 'required|integer|min:1',
            'num_contestants' => 'required|integer|min:1',
            'tabulator_name' => 'nullable|string|max:255',
        ]);

        $contest->update([
            'name' => $validated['name'],
            'type' => $validated['type'],
            'judge_count' => $validated['num_judges'],
            'contestant_count' => $validated['num_contestants'],
            'tabulator_name' => $validated['tabulator_name'],
        ]);

        return redirect()->route('contests.settings', $contest)->with('success', 'Contest updated successfully.');
    }

    public function activate(Request $request, Contest $contest)
    {
        $contest->update(['active' => true]);
        return back()->with('success', 'Contest activated.');
    }

    public function complete(Request $request, Contest $contest)
    {
        $contest->update(['completed' => true]);
        return back()->with('success', 'Contest marked as completed.');
    }

    public function storeContestant(Request $request, Contest $contest)
    {
        $validated = $request->validate([
            'number' => 'required|integer',
            'name' => 'required|string|max:255',
            'second_name' => 'nullable|string|max:255',
            'team_name' => 'nullable|string|max:255',
        ]);

        $contest->contestants()->create($validated);

        return back()->with('success', 'Contestant added.');
    }

    public function storeJudge(Request $request, Contest $contest)
    {
        $validated = $request->validate([
            'access_code' => 'required|string|unique:judges,access_code',
        ]);

        $contest->judges()->create($validated);

        return back()->with('success', 'Judge added.');
    }

    public function storeExposure(Request $request, Contest $contest)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'order' => 'required|integer|min:1',
            'is_final' => 'boolean',
            'carry_over_percentage' => 'nullable|numeric|min:0|max:100',
            'top_n_qualifiers' => 'nullable|integer|min:1',
        ]);

        $contest->exposures()->create($validated);

        return back()->with('success', 'Exposure added.');
    }

    public function storeCriterion(Request $request, Contest $contest, Exposure $exposure)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'percentage' => 'required|numeric|min:0|max:100',
            'min_score' => 'required|numeric',
            'max_score' => 'required|numeric|gt:min_score',
            'sort_order' => 'required|integer',
        ]);

        $exposure->criteria()->create([
            'name' => $validated['name'],
            'percentage' => $validated['percentage'],
            'min_score' => $validated['min_score'],
            'max_score' => $validated['max_score'],
            'order' => $validated['sort_order'],
        ]);

        return back()->with('success', 'Criterion added.');
    }

    public function toggleExposureLock(Contest $contest, Exposure $exposure)
    {
        $exposure->update(['locked' => !$exposure->locked]);
        return back()->with('success', 'Exposure lock status updated.');
    }

    public function tabulate(Contest $contest)
    {
        $contest->load('exposures.criteria', 'contestants', 'judges');
        return view('contests.tabulate', compact('contest'));
    }

    public function results(Contest $contest)
    {
        $contest->load('exposures');
        return view('contests.results', compact('contest'));
    }

    public function printScores(Contest $contest)
    {
        $contest->load('exposures.criteria', 'contestants', 'judges');
        return view('contests.print-scores', compact('contest'));
    }

    public function printResults(Contest $contest)
    {
        $contest->load('exposures');
        return view('contests.print-results', compact('contest'));
    }

    public function printRankings(Contest $contest)
    {
        $contest->load('exposures');
        return view('contests.print-rankings', compact('contest'));
    }
}
