<?php

namespace App\Http\Controllers;

use App\Models\EquipmentAsset;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class OtherEquipmentController extends Controller
{
    private const TYPES = ['Laptop', 'SSD', 'HDD', 'RAM', 'Monitor'];
    private const STATUSES = ['Working', 'For Maintenance', 'For Checking', 'Retired'];

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $type = (string) $request->query('type', '');
        $status = (string) $request->query('status', '');
        $office = (string) $request->query('office', '');
        $query = EquipmentAsset::query()
            ->when($search !== '', fn ($q) => $q->where(function ($sub) use ($search) {
                $like = '%' . mb_strtolower($search) . '%';
                foreach (['equipment_name','equipment_type','office','brand','model','serial_number','capacity','status'] as $column) {
                    $sub->orWhereRaw('LOWER(COALESCE(' . $column . ', ?)) LIKE ?', ['', $like]);
                }
            }))
            ->when(in_array($type, self::TYPES, true), fn ($q) => $q->where('equipment_type', $type))
            ->when(in_array($status, self::STATUSES, true), fn ($q) => $q->where('status', $status))
            ->when($office !== '', fn ($q) => $q->where('office', $office));
        $assets = $query->orderBy('equipment_type')->orderBy('equipment_name')->paginate(10)->withQueryString();
        $offices = EquipmentAsset::whereNotNull('office')->distinct()->orderBy('office')->pluck('office');
        return view('other-equipment.index', compact('assets','search','type','status','office','offices'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'equipment_type' => ['required', Rule::in(self::TYPES)],
            'equipment_name' => ['required','string','max:255'],
            'office' => ['required','string','max:255'],
            'brand' => ['nullable','string','max:255'], 'model' => ['nullable','string','max:255'],
            'serial_number' => ['nullable','string','max:255','unique:equipment_assets,serial_number'],
            'capacity' => ['nullable','string','max:100'], 'interface' => ['nullable','string','max:100'],
            'memory_type' => ['nullable','string','max:100'], 'speed' => ['nullable','string','max:100'],
            'processor' => ['nullable','string','max:255'], 'laptop_ram' => ['nullable','string','max:100'],
            'laptop_ssd' => ['nullable','string','max:100'], 'laptop_hd' => ['nullable','string','max:100'], 'screen_size' => ['nullable','string','max:100'],
            'resolution' => ['nullable','string','max:100'],
            'status' => ['required', Rule::in(self::STATUSES)], 'remarks' => ['nullable','string','max:2000'],
        ]);
        EquipmentAsset::create($validated);
        return redirect()->route('other-equipment.index')->with('success', $validated['equipment_type'] . ' added successfully.');
    }
}
