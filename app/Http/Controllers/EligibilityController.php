<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Eligibility;

class EligibilityController extends Controller
{
    public function index()
    {
        return view('modules.Hiringprocess.eligibility');
    }
    public function get()
    {
        $data = Eligibility::latest()->first();

        if ($data) {
            return response()->json([
                'status' => true,
                'data'   => $data,
            ]);
        }

        return response()->json([
            'status' => false,
            'data'   => null,
        ]);
    }

    public function save(Request $request)
    {
        $request->validate([
            'experience'  => 'required|string|max:500',
            'education'   => 'required|string|max:500',
            'tech_stacks' => 'required|string',
            'stages'      => 'required|string',
        ]);

        $fields = [
            'experience'       => $request->experience,
            'education'        => $request->education,
            'education_note'   => $request->education_note,
            'tech_stacks'      => $request->tech_stacks,
            'stages'           => $request->stages,         // stored as JSON string
            'note_text'        => $request->note_text,
            'portal_link_text' => $request->portal_link_text,
            'portal_url'       => $request->portal_url,
        ];

        if ($request->filled('eligibility_id')) {
            $eligibility = Eligibility::find($request->eligibility_id);
            if ($eligibility) {
                $eligibility->update($fields);
                $message = 'Eligibility updated successfully!';
            } else {
                return response()->json(['status' => false, 'message' => 'Record not found.']);
            }
        } else {
           
            $eligibility = Eligibility::latest()->first();
            if ($eligibility) {
                $eligibility->update($fields);
                $message = 'Eligibility updated successfully!';
            } else {
                Eligibility::create($fields);
                $message = 'Eligibility saved successfully!';
            }
        }

        return response()->json([
            'status'  => true,
            'message' => $message,
        ]);
    }
}