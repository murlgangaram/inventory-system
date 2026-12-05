<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Computer;
use App\Models\Employee;
use App\Models\Printer;
use App\Models\EquipmentAsset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class EquipmentController extends Controller
{
    private function findEquipment(string $type, int $equipmentId): Computer|Printer|EquipmentAsset
    {
        $model = match (strtolower($type)) {
            'computer' => Computer::class,
            'printer' => Printer::class,
            'laptop', 'ssd', 'hdd', 'ram', 'monitor' => EquipmentAsset::class,
            default => abort(404),
        };

        $equipment = $model::findOrFail($equipmentId);
        if ($equipment instanceof EquipmentAsset && strtolower($equipment->equipment_type) !== strtolower($type)) abort(404);
        return $equipment;
    }

    public function show(string $type, int $equipmentId): View
    {
        $equipment = $this->findEquipment($type, $equipmentId);
        $equipment->load([
            'assignments.employee',
            'maintenanceRecords',
            'transfers.fromEmployee',
            'transfers.toEmployee',
        ]);

        $activeAssignment = $equipment->assignments->firstWhere('returned_at', null);

        return view('equipment.show', [
            'equipment' => $equipment,
            'equipmentType' => strtolower($type),
            'activeAssignment' => $activeAssignment,
            'employees' => Employee::orderBy('full_name')->get(),
        ]);
    }

    /** Update purchase, warranty and invoice details for any equipment type. */
    public function updatePurchaseWarranty(Request $request, string $type, int $equipmentId): RedirectResponse
    {
        $equipment = $this->findEquipment($type, $equipmentId);

        $validated = $request->validate([
            'purchase_date' => ['nullable', 'date'],
            'supplier' => ['nullable', 'string', 'max:255'],
            'purchase_price' => ['nullable', 'numeric', 'min:0', 'max:9999999999.99'],
            'warranty_expiration_date' => ['nullable', 'date'],
            'invoice' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
        ]);

        unset($validated['invoice']);

        if ($request->hasFile('invoice')) {
            $newPath = $request->file('invoice')->store('equipment-invoices', 'public');
            if ($equipment->invoice_path) {
                Storage::disk('public')->delete($equipment->invoice_path);
            }
            $validated['invoice_path'] = $newPath;
        }

        $equipment->update($validated);

        return redirect()->route('equipment.show', [
            'type' => strtolower($type),
            'equipmentId' => $equipmentId,
        ])->with('success', 'Purchase and warranty information updated successfully.');
    }

    public function storeMaintenance(Request $request, string $type, int $equipmentId): RedirectResponse
    {
        $equipment = $this->findEquipment($type, $equipmentId);
        $validated = $request->validate([
            'history_action' => ['required', Rule::in(['maintenance'])],
            'reported_at' => ['required', 'date'],
            'issue' => ['required', 'string', 'max:2000'],
            'action_taken' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', Rule::in(['Open', 'In Progress', 'Completed'])],
            'completed_at' => ['nullable', 'date', 'after_or_equal:reported_at'],
            'cost' => ['nullable', 'numeric', 'min:0', 'max:999999999'],
        ]);

        if ($validated['status'] === 'Completed' && empty($validated['completed_at'])) {
            $validated['completed_at'] = now()->toDateString();
        }

        DB::transaction(function () use ($equipment, $validated) {
            $equipment->maintenanceRecords()->create($validated);
            if ($validated['status'] !== 'Completed') {
                $equipment->update(['status' => 'For Maintenance']);
            }
        });

        return redirect()->route('equipment.show', ['type' => strtolower($type), 'equipmentId' => $equipmentId])
            ->with('success', 'Maintenance record added successfully.');
    }

    /** Assign equipment to an employee from its equipment profile. */
    public function storeAssignmentActivity(Request $request, string $type, int $equipmentId): RedirectResponse
    {
        $equipment = $this->findEquipment($type, $equipmentId);

        $validated = $request->validate([
            'history_action' => ['required', Rule::in(['assignment'])],
            'employee_id' => ['required', 'integer', 'exists:employees,id'],
            'assigned_at' => ['required', 'date'],
            'remarks' => ['nullable', 'string', 'max:2000'],
        ]);

        if ($equipment->activeAssignments()->exists()) {
            return back()->withInput()->withErrors([
                'employee_id' => 'This equipment is already assigned. Return the current assignment before assigning it to another employee.',
            ]);
        }

        $equipment->assignments()->create([
            'employee_id' => $validated['employee_id'],
            'assigned_at' => $validated['assigned_at'],
            'remarks' => $validated['remarks'] ?? null,
        ]);

        return redirect()->route('equipment.show', ['type' => strtolower($type), 'equipmentId' => $equipmentId])
            ->with('success', 'Equipment assignment saved successfully.');
    }

    /** Record an office transfer and optionally reassign the equipment. */
    public function storeTransfer(Request $request, string $type, int $equipmentId): RedirectResponse
    {
        $equipment = $this->findEquipment($type, $equipmentId);
        $activeAssignment = $equipment->assignments()->whereNull('returned_at')->first();

        $validated = $request->validate([
            'history_action' => ['required', Rule::in(['transfer'])],
            'to_office' => ['required', 'string', 'max:255', Rule::notIn([$equipment->office])],
            'transferred_at' => ['required', 'date'],
            // Leave blank to keep the current assigned employee.
            'to_employee_id' => ['nullable', 'integer', 'exists:employees,id'],
            'remarks' => ['nullable', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($equipment, $activeAssignment, $validated) {
            $oldEmployeeId = $activeAssignment?->employee_id;
            $newEmployeeId = $validated['to_employee_id'] ?? $oldEmployeeId;

            $equipment->transfers()->create([
                'from_office' => $equipment->office,
                'to_office' => $validated['to_office'],
                'transferred_at' => $validated['transferred_at'],
                'remarks' => $validated['remarks'] ?? null,
                'from_employee_id' => $oldEmployeeId,
                'to_employee_id' => $newEmployeeId,
            ]);

            $equipment->update(['office' => $validated['to_office']]);

            // Only close/recreate the assignment when a different employee is selected.
            if (!empty($validated['to_employee_id']) && (int) $validated['to_employee_id'] !== (int) $oldEmployeeId) {
                if ($activeAssignment) {
                    $activeAssignment->update(['returned_at' => $validated['transferred_at']]);
                }

                Assignment::create([
                    'equipment_type' => get_class($equipment),
                    'equipment_id' => $equipment->id,
                    'employee_id' => $validated['to_employee_id'],
                    'assigned_at' => $validated['transferred_at'],
                    'remarks' => 'Reassigned during office transfer' . (!empty($validated['remarks']) ? ': ' . $validated['remarks'] : ''),
                ]);
            }
        });

        return redirect()->route('equipment.show', ['type' => strtolower($type), 'equipmentId' => $equipmentId])
            ->with('success', 'Equipment transfer recorded successfully.');
    }
}
