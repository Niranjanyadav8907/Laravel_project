<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\UserQuizAttempt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;

class LeaderboardController extends Controller
{
    /**
     * Leaderboard Index Page
     */
    public function index()
    {
        $check_access = Gate::allows('check-access', ['TopScorers', 'View']);

        if ($check_access) {
            return view('modules.leaderboard.leaderboard');
        }

        abort(403, 'Unauthorized');
    }

    /**
     * Get Leaderboard Data (AJAX)
     */
    public function getLeaderboardData(Request $request)
    {
        $leaderboard = UserQuizAttempt::select(
                'user_id',
                DB::raw('MAX(total_attempt_question) as total_attempt_question'),
                DB::raw('MAX(total_questions) as total_questions'),
                DB::raw('MAX(started_at) as started_at'),
                DB::raw('MAX(finished_at) as finished_at'),
                DB::raw('SUM(score) as total_score'),
                DB::raw('MAX(score) as highest_score'),
                DB::raw('MAX(quiz_id) as quiz_id'),
                DB::raw('COUNT(id) as total_attempts')
            )
            ->where('status', 'completed')
            ->whereHas('user') // Deleted users ko exclude karega
            ->with([
                'user:id,name,email',
                'quiz:id,quiz_title,quiz_image'
            ])
            ->groupBy('user_id')
            ->orderByRaw('SUM(score) DESC')
            ->get();

        $rank = 1;

        $leaderboard->transform(function ($item) use (&$rank) {
            $item->rank = $rank++;
            return $item;
        });

        return response()->json([
            'status' => true,
            'data'   => $leaderboard
        ]);
    }

    /**
     * Delete all quiz attempts of a user
     */
    public function deleteLeaderboardEntry(Request $request)
    {
        $request->validate([
            'user_id' => 'required|integer'
        ]);

        try {
            $deleted = UserQuizAttempt::where('user_id', $request->user_id)
                ->where('status', 'completed')
                ->delete();

            if ($deleted > 0) {
                return response()->json([
                    'status'  => true,
                    'message' => 'Record deleted successfully!'
                ]);
            }

            return response()->json([
                'status'  => false,
                'message' => 'No record found to delete.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong: ' . $e->getMessage()
            ], 500);
        }
    }
}