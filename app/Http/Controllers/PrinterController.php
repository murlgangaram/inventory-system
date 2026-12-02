<?php

namespace App\Http\Controllers;

use App\Models\Printer;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PrinterController extends Controller
{
    private const STATUSES = ['Working', 'For Maintenance', 'For Checking', 'Retired'];

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $status = (string) $request->query('status', '');
        $office = (string) $request->query('office', '');
        $sort = (string) $request->query('sort', 'printer_name');
        $direction = strtolower((string) $request->query('direction', 'asc'));

        $sortable = ['printer_name', 'office', 'brand', 'model', 'serial_number', 'status'];
        if (! in_array($sort, $sortable, true)) $sort = 'printer_name';
        if (! in_array($direction, ['asc', 'desc'], true)) $direction = 'asc';
        if ($status !== '' && ! in_array($status, self::STATUSES, true)) $status = '';

        $query = Printer::query()->when($search !== '', function ($query) use ($search) {
            $like = '%' . mb_strtolower($search) . '%';
            $query->where(function ($q) use ($like) {
                foreach (['printer_name', 'office', 'brand', 'model', 'serial_number', 'status'] as $column) {
                    $q->orWhereRaw('LOWER(COALESCE(' . $column . ', ?)) LIKE ?', ['', $like]);
                }
                $q->orWhereExists(function ($sub) use ($like) {
                    $sub->selectRaw('1')
                        ->from('equipment_assignments')
                        ->join('employees', 'employees.id', '=', 'equipment_assignments.employee_id')
                        ->whereColumn('equipment_assignments.equipment_id', 'printers.id')
                        ->where('equipment_assignments.equipment_type', Printer::class)
                        ->whereNull('equipment_assignments.returned_at')
                        ->whereRaw('LOWER(COALESCE(employees.full_name, ?)) LIKE ?', ['', $like]);
                });
            });
        })->when($status !== '', fn ($q) => $q->where('status', $status))
          ->when($office !== '', fn ($q) => $q->where('office', $office));

        $printers = (clone $query)->orderBy($sort, $direction)->paginate(10)->withQueryString();
        $offices = Printer::query()->whereNotNull('office')->where('office', '<>', '')->distinct()->orderBy('office')->pluck('office');
        $stats = [
            'total' => Printer::count(),
            'working' => Printer::where('status', 'Working')->count(),
            'maintenance' => Printer::where('status', 'For Maintenance')->count(),
            'checking' => Printer::where('status', 'For Checking')->count(),
            'retired' => Printer::where('status', 'Retired')->count(),
        ];

        return view('printers.index', compact('printers', 'search', 'status', 'office', 'offices', 'stats', 'sort', 'direction'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'printer_name' => ['required', 'string', 'max:255'], 'office' => ['required', 'string', 'max:255'],
            'brand' => ['nullable', 'string', 'max:255'], 'model' => ['nullable', 'string', 'max:255'],
            'serial_number' => ['nullable', 'string', 'max:255', 'unique:printers,serial_number'],
            'status' => ['required', Rule::in(self::STATUSES)], 'remarks' => ['nullable', 'string'],
        ]);
        Printer::create($validated);
        return redirect()->route('printers.index')->with('success', 'Printer added successfully.');
    }

    public function update(Request $request, Printer $printer): RedirectResponse
    {
        $validated = $request->validate([
            'printer_name' => ['required', 'string', 'max:255'], 'office' => ['required', 'string', 'max:255'],
            'brand' => ['nullable', 'string', 'max:255'], 'model' => ['nullable', 'string', 'max:255'],
            'serial_number' => ['nullable', 'string', 'max:255', Rule::unique('printers', 'serial_number')->ignore($printer->id)],
            'status' => ['required', Rule::in(self::STATUSES)], 'remarks' => ['nullable', 'string'],
        ]);
        $printer->update($validated);
        return redirect()->route('printers.index')->with('success', 'Printer updated successfully.');
    }
}
