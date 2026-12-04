<?php

namespace App\Http\Controllers;

use App\Models\Computer;
use App\Models\EquipmentAsset;
use App\Models\Printer;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Pagination\LengthAwarePaginator;

class ComputerController extends Controller
{
    private const STATUSES = ['Working', 'For Maintenance', 'For Checking', 'Retired'];

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $status = (string) $request->query('status', '');
        $office = (string) $request->query('office', '');
        $type = (string) $request->query('type', '');
        $allowedTypes = ['Computer', 'Printer', 'Laptop', 'SSD', 'HDD', 'RAM', 'Monitor'];
        if ($type !== '' && ! in_array($type, $allowedTypes, true)) $type = '';
        $sort = (string) $request->query('sort', 'computer_name');
        $direction = strtolower((string) $request->query('direction', 'asc'));

        $sortable = ['asset_tag', 'computer_name', 'office', 'brand', 'model', 'serial_number', 'status'];
        if (! in_array($sort, $sortable, true)) $sort = 'computer_name';
        if (! in_array($direction, ['asc', 'desc'], true)) $direction = 'asc';
        if ($status !== '' && ! in_array($status, self::STATUSES, true)) $status = '';

        $query = Computer::query()->when($search !== '', function ($query) use ($search) {
            $like = '%' . mb_strtolower($search) . '%';
            $query->where(function ($q) use ($like) {
                foreach (['asset_tag', 'computer_name', 'office', 'brand', 'model', 'serial_number', 'mac_address', 'cpu', 'ram', 'ssd', 'hd', 'status'] as $column) {
                    $q->orWhereRaw('LOWER(COALESCE(' . $column . ', ?)) LIKE ?', ['', $like]);
                }
                $q->orWhereExists(function ($sub) use ($like) {
                    $sub->selectRaw('1')
                        ->from('equipment_assignments')
                        ->join('employees', 'employees.id', '=', 'equipment_assignments.employee_id')
                        ->whereColumn('equipment_assignments.equipment_id', 'computers.id')
                        ->where('equipment_assignments.equipment_type', Computer::class)
                        ->whereNull('equipment_assignments.returned_at')
                        ->whereRaw('LOWER(COALESCE(employees.full_name, ?)) LIKE ?', ['', $like]);
                });
            });
        })->when($status !== '', fn ($q) => $q->where('status', $status))
          ->when($office !== '', fn ($q) => $q->where('office', $office));

        $computers = (clone $query)->orderBy($sort, $direction)->paginate(10)->withQueryString();
        $offices = Computer::query()->whereNotNull('office')->where('office', '<>', '')->pluck('office')
            ->merge(Printer::query()->whereNotNull('office')->where('office', '<>', '')->pluck('office'))
            ->merge(EquipmentAsset::query()->whereNotNull('office')->where('office', '<>', '')->pluck('office'))
            ->unique()->sort()->values();
        $stats = [
            'total' => Computer::count() + Printer::count() + EquipmentAsset::count(),
            'working' => Computer::where('status', 'Working')->count() + Printer::where('status', 'Working')->count() + EquipmentAsset::where('status', 'Working')->count(),
            'maintenance' => Computer::where('status', 'For Maintenance')->count() + Printer::where('status', 'For Maintenance')->count() + EquipmentAsset::where('status', 'For Maintenance')->count(),
            'checking' => Computer::where('status', 'For Checking')->count() + Printer::where('status', 'For Checking')->count() + EquipmentAsset::where('status', 'For Checking')->count(),
            'retired' => Computer::where('status', 'Retired')->count() + Printer::where('status', 'Retired')->count() + EquipmentAsset::where('status', 'Retired')->count(),
        ];

        $otherEquipment = EquipmentAsset::query()
            ->when($search !== '', function ($q) use ($search) {
                $like = '%' . mb_strtolower($search) . '%';
                $q->where(function ($sub) use ($like) {
                    foreach (['asset_tag', 'equipment_name', 'equipment_type', 'office', 'brand', 'model', 'serial_number', 'capacity', 'memory_type', 'status'] as $column) {
                        $sub->orWhereRaw('LOWER(COALESCE(' . $column . ', ?)) LIKE ?', ['', $like]);
                    }
                });
            })
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->when($office !== '', fn ($q) => $q->where('office', $office))
            ->when($type !== '', function ($q) use ($type) {
                if (in_array($type, ['Laptop', 'SSD', 'HDD', 'RAM', 'Monitor'], true)) {
                    $q->where('equipment_type', $type);
                } else {
                    $q->whereRaw('1 = 0');
                }
            })
            ->orderBy('equipment_type')->orderBy('equipment_name')->get();

        $totalEquipmentCount = Computer::count() + Printer::count() + EquipmentAsset::count();

        $otherEquipmentStats = [
            'total' => EquipmentAsset::count(),
            'working' => EquipmentAsset::where('status', 'Working')->count(),
            'maintenance' => EquipmentAsset::where('status', 'For Maintenance')->count(),
            'checking' => EquipmentAsset::where('status', 'For Checking')->count(),
            'retired' => EquipmentAsset::where('status', 'Retired')->count(),
        ];

        $printerQuery = Printer::query()
            ->when($search !== '', function ($q) use ($search) {
                $like = '%' . mb_strtolower($search) . '%';
                $q->where(function ($sub) use ($like) {
                    foreach (['asset_tag', 'printer_name', 'office', 'brand', 'model', 'serial_number', 'status'] as $column) {
                        $sub->orWhereRaw('LOWER(COALESCE(' . $column . ', ?)) LIKE ?', ['', $like]);
                    }
                    $sub->orWhereExists(function ($assignment) use ($like) {
                        $assignment->selectRaw('1')->from('equipment_assignments')
                            ->join('employees', 'employees.id', '=', 'equipment_assignments.employee_id')
                            ->whereColumn('equipment_assignments.equipment_id', 'printers.id')
                            ->where('equipment_assignments.equipment_type', Printer::class)
                            ->whereNull('equipment_assignments.returned_at')
                            ->whereRaw('LOWER(COALESCE(employees.full_name, ?)) LIKE ?', ['', $like]);
                    });
                });
            })
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->when($office !== '', fn ($q) => $q->where('office', $office))
            ->when($type !== '' && $type !== 'Printer', fn ($q) => $q->whereRaw('1 = 0'));

        $allRows = collect();
        if ($type === '' || $type === 'Computer') foreach ((clone $query)->get() as $item) {
            $allRows->push(['kind' => 'Computer', 'name' => $item->computer_name, 'type' => 'computer', 'item' => $item]);
        }
        if ($type === '' || $type === 'Printer') foreach ((clone $printerQuery)->get() as $item) {
            $allRows->push(['kind' => 'Printer', 'name' => $item->printer_name, 'type' => 'printer', 'item' => $item]);
        }
        foreach ($otherEquipment as $item) {
            $allRows->push(['kind' => $item->equipment_type, 'name' => $item->equipment_name, 'type' => strtolower($item->equipment_type), 'item' => $item]);
        }

        $allRows = $allRows->sortBy(function ($row) use ($sort) {
            $item = $row['item'];
            return match ($sort) {
                'asset_tag' => strtolower((string) $item->asset_tag),
                'office' => strtolower((string) $item->office),
                'brand' => strtolower((string) $item->brand),
                'model' => strtolower((string) $item->model),
                'serial_number' => strtolower((string) $item->serial_number),
                'status' => strtolower((string) $item->status),
                default => strtolower((string) $row['name']),
            };
        }, SORT_REGULAR, $direction === 'desc')->values();

        $perPage = 10;
        $page = LengthAwarePaginator::resolveCurrentPage();
        $allEquipment = new LengthAwarePaginator(
            $allRows->forPage($page, $perPage)->values(),
            $allRows->count(),
            $perPage,
            $page,
            ['path' => request()->url(), 'query' => request()->query()]
        );

        return view('computers.index', compact('computers', 'otherEquipment', 'otherEquipmentStats', 'allEquipment', 'totalEquipmentCount', 'search', 'status', 'office', 'type', 'offices', 'stats', 'sort', 'direction'));
    }

    public function store(Request $request): RedirectResponse
    {
        $type = (string) $request->input('equipment_type', 'Computer');
        $allowedTypes = ['Computer', 'Printer', 'Laptop', 'SSD', 'HDD', 'RAM', 'Monitor'];

        if (! in_array($type, $allowedTypes, true)) {
            return back()->withErrors(['equipment_type' => 'Please select a valid equipment type.'])->withInput();
        }

        $commonRules = [
            'office' => ['required', 'string', 'max:255'],
            'brand' => ['nullable', 'string', 'max:100'],
            'model' => ['nullable', 'string', 'max:100'],
            'status' => ['required', Rule::in(self::STATUSES)],
            'remarks' => ['nullable', 'string', 'max:2000'],
        ];

        if ($type === 'Printer') {
            $validated = $request->validate($commonRules + [
                'printer_name' => ['required', 'string', 'max:255'],
                'serial_number' => ['nullable', 'string', 'max:100', 'unique:printers,serial_number'],
            ], [
                'printer_name.required' => 'Please enter a printer name.',
                'office.required' => 'Please select or enter an office.',
                'serial_number.unique' => 'This serial number is already registered.',
                'status.in' => 'Please select a valid equipment status.',
            ]);

            Printer::create($validated);
            return redirect()->route('computers.index')->with('success', 'Printer added successfully.');
        }

        if ($type === 'Computer') {
            $validated = $request->validate($commonRules + [
                'computer_name' => ['required', 'string', 'max:255'],
                'ram' => ['nullable', 'string', 'max:100'],
                'cpu' => ['nullable', 'string', 'max:150'],
                'ssd' => ['nullable', 'string', 'max:100'],
                'hd' => ['nullable', 'string', 'max:100'],
                'serial_number' => ['nullable', 'string', 'max:100', 'unique:computers,serial_number'],
                'mac_address' => ['nullable', 'string', 'max:17', 'regex:/\A(?:[0-9A-Fa-f]{2}[:-]){5}[0-9A-Fa-f]{2}\z/', 'unique:computers,mac_address'],
            ], [
                'computer_name.required' => 'Please enter a computer name.',
                'office.required' => 'Please select or enter an office.',
                'serial_number.unique' => 'This serial number is already registered.',
                'mac_address.regex' => 'Enter a valid MAC address, e.g. 00:1A:2B:3C:4D:5E.',
                'mac_address.unique' => 'This MAC address is already registered.',
                'status.in' => 'Please select a valid equipment status.',
            ]);

            Computer::create($validated);
            return redirect()->route('computers.index')->with('success', 'Computer added successfully.');
        }

        $validated = $request->validate($commonRules + [
            'equipment_name' => ['required', 'string', 'max:255'],
            'serial_number' => ['nullable', 'string', 'max:100', 'unique:equipment_assets,serial_number'],
            'capacity' => ['nullable', 'string', 'max:100'],
            'interface' => ['nullable', 'string', 'max:100'],
            'memory_type' => ['nullable', 'string', 'max:100'],
            'speed' => ['nullable', 'string', 'max:100'],
            'processor' => ['nullable', 'string', 'max:150'],
            'laptop_ram' => ['nullable', 'string', 'max:100'],
            'laptop_ssd' => ['nullable', 'string', 'max:100'],
            'laptop_hd' => ['nullable', 'string', 'max:100'],
            'screen_size' => ['nullable', 'string', 'max:50'],
            'resolution' => ['nullable', 'string', 'max:50'],
        ], [
            'equipment_name.required' => 'Please enter an equipment name.',
            'office.required' => 'Please select or enter an office.',
            'serial_number.unique' => 'This serial number is already registered.',
            'status.in' => 'Please select a valid equipment status.',
        ]);

        $validated['equipment_type'] = $type;
        EquipmentAsset::create($validated);

        return redirect()->route('computers.index')->with('success', $type . ' added successfully.');
    }

    public function updateOtherEquipment(Request $request, EquipmentAsset $equipmentAsset): RedirectResponse
    {
        $validated = $request->validate([
            'equipment_name' => ['required', 'string', 'max:255'],
            'office' => ['required', 'string', 'max:255'],
            'brand' => ['nullable', 'string', 'max:255'],
            'model' => ['nullable', 'string', 'max:255'],
            'serial_number' => ['nullable', 'string', 'max:255', Rule::unique('equipment_assets', 'serial_number')->ignore($equipmentAsset->id)],
            'capacity' => ['nullable', 'string', 'max:100'],
            'interface' => ['nullable', 'string', 'max:100'],
            'memory_type' => ['nullable', 'string', 'max:100'],
            'speed' => ['nullable', 'string', 'max:100'],
            'processor' => ['nullable', 'string', 'max:255'],
            'laptop_ram' => ['nullable', 'string', 'max:100'],
            'laptop_ssd' => ['nullable', 'string', 'max:100'],
            'laptop_hd' => ['nullable', 'string', 'max:100'],
            'screen_size' => ['nullable', 'string', 'max:100'],
            'resolution' => ['nullable', 'string', 'max:100'],
            'status' => ['required', Rule::in(self::STATUSES)],
            'remarks' => ['nullable', 'string', 'max:2000'],
        ]);

        // Keep the existing equipment category unchanged while editing its details.
        $equipmentAsset->update($validated);

        return redirect()->route('computers.index')->with('success', $equipmentAsset->equipment_type . ' updated successfully.');
    }

    public function update(Request $request, Computer $computer): RedirectResponse
    {
        $validated = $request->validate([
            'computer_name' => ['required', 'string', 'max:255'], 'office' => ['required', 'string', 'max:255'],
            'ram' => ['nullable', 'string', 'max:100'], 'cpu' => ['nullable', 'string', 'max:255'],
            'ssd' => ['nullable', 'string', 'max:100'], 'hd' => ['nullable', 'string', 'max:100'],
            'brand' => ['nullable', 'string', 'max:255'], 'model' => ['nullable', 'string', 'max:255'],
            'serial_number' => ['nullable', 'string', 'max:255', Rule::unique('computers', 'serial_number')->ignore($computer->id)],
            'mac_address' => ['nullable', 'string', 'max:255', Rule::unique('computers', 'mac_address')->ignore($computer->id)],
            'status' => ['required', Rule::in(self::STATUSES)], 'remarks' => ['nullable', 'string'],
        ]);
        $computer->update($validated);
        return redirect()->route('computers.index')->with('success', 'Computer updated successfully.');
    }
}
