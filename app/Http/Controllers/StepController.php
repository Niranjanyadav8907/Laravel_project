<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HiringStep;

class StepController extends Controller
{
    public function index()
    {
        return view('modules.Hiringprocess.step');
    }

    public function get()
    {
        $steps = HiringStep::orderBy('step_order')->get();

        return response()->json([
            'status' => true,
            'steps'  => $steps,
        ]);
    }

    public function save(Request $request)
    {
        $request->validate([
            'steps'                => 'required|array|min:1',
            'steps.*.step_order'   => 'required|integer',
            'steps.*.step_label'   => 'required|string|max:50',
            'steps.*.step_text'    => 'required|string|max:500',
        ]);

        foreach ($request->steps as $stepData) {
            HiringStep::updateOrCreate(
                ['step_order' => $stepData['step_order']],
                [
                    'step_label' => $stepData['step_label'],
                    'step_text'  => $stepData['step_text'],
                ]
            );
        }

        $incomingOrders = collect($request->steps)->pluck('step_order')->toArray();
        HiringStep::whereNotIn('step_order', $incomingOrders)->delete();

        return response()->json([
            'status'  => true,
            'message' => 'Steps saved successfully!',
        ]);
    }
}