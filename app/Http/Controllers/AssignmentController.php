<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AssignmentController extends Controller
{
    // Return equipment from the Manage Equipment History modal.
    public function returnEquipment(Request $request, Assignment $assignment)
    {
        $validated = $request->validate([
            'history_action' => ['required', Rule::in(['assignment'])],
            'returned_at' => ['required', 'date', 'after_or_equal:assigned_at'],
        ]);

        if ($assignment->returned_at !== null) {
            return back()->withErrors([
                'returned_at' => 'This equipment has already been returned.',
            ]);
        }

        DB::transaction(function () use ($assignment, $validated) {
            $assignment->update(['returned_at' => $validated['returned_at']]);

            $equipment = $assignment->equipment;
            if ($equipment && ! in_array($equipment->status, ['Under Maintenance', 'Under Inspection', 'Retired'], true)) {
                $equipment->update(['status' => 'Available']);
            }
        });

        return back()->with('success', 'Equipment return saved. The current assignment was cleared and the equipment status is now Available.');
    }
}
