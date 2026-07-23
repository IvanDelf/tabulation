<?php

namespace App\Http\Controllers;

use App\Models\Judge;
use App\Models\Exposure;
use App\Models\Score;
use Illuminate\Http\Request;

class JudgeController extends Controller
{
    public function loginForm()
    {
        return view('judge.login');
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'access_code' => 'required|string',
        ]);

        $judge = Judge::where('access_code', $validated['access_code'])->first();

        if (!$judge) {
            return back()->withErrors(['access_code' => 'Invalid access code.']);
        }

        session(['judge_id' => $judge->id, 'contest_id' => $judge->contest_id]);

        return redirect()->route('judge.score');
    }

    public function scoreForm()
    {
        if (!session('judge_id')) {
            return redirect()->route('judge.loginForm');
        }

        $judge = Judge::find(session('judge_id'));
        $contest = $judge->contest;
        $exposure = $contest->exposures()->first();

        return view('judge.score', compact('judge', 'contest', 'exposure'));
    }

    public function submitScore(Request $request, Exposure $exposure)
    {
        if (!session('judge_id')) {
            return redirect()->route('judge.loginForm');
        }

        if ($exposure->locked) {
            return back()->withErrors(['error' => 'This exposure is locked.']);
        }

        $validated = $request->validate([
            'scores' => 'nullable|array',
            'scores.*' => 'nullable|array',
            'scores.*.*' => 'nullable|numeric',
        ]);

        if (!$validated['scores'] || !count(array_filter($validated['scores']))) {
            return back()->withErrors(['scores' => 'Please enter at least one score.']);
        }

        $judge = Judge::find(session('judge_id'));
        $scoreCount = 0;

        foreach ($validated['scores'] as $contestantId => $criteriaScores) {
            if ($criteriaScores) {
                foreach ($criteriaScores as $criterionId => $score) {
                    if ($score !== null && $score !== '') {
                        Score::updateOrCreate(
                            [
                                'contest_id' => $judge->contest_id,
                                'exposure_id' => $exposure->id,
                                'contestant_id' => $contestantId,
                                'judge_id' => $judge->id,
                                'criterion_id' => $criterionId,
                            ],
                            ['value' => $score]
                        );
                        $scoreCount++;
                    }
                }
            }
        }

        if ($scoreCount === 0) {
            return back()->withErrors(['scores' => 'Please enter at least one score.']);
        }

        return redirect()->route('judge.score')->with('success', 'Scores submitted successfully.');
    }

    public function logout()
    {
        session()->forget(['judge_id', 'contest_id']);
        return redirect()->route('judge.loginForm')->with('success', 'Logged out successfully.');
    }
}
