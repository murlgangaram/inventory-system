<?php

namespace App\Http\Controllers;

use App\Models\Computer;
use App\Models\EquipmentAsset;
use App\Models\Printer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EquipmentSpreadsheetController extends Controller
{
    private const HEADERS = [
        'Asset Tag', 'Equipment Type', 'Equipment Name', 'Office', 'Brand', 'Model', 'Serial Number',
        'Status', 'RAM', 'CPU', 'SSD', 'HDD', 'MAC Address', 'Capacity', 'Interface',
        'Memory Type', 'Speed', 'Processor', 'Laptop RAM', 'Laptop SSD', 'Laptop HDD',
        'Screen Size', 'Resolution', 'Remarks',
    ];

    private const STATUSES = ['Working', 'For Maintenance', 'For Checking', 'Retired'];
    private const TYPES = ['Computer', 'Printer', 'Laptop', 'SSD', 'HDD', 'RAM', 'Monitor'];

    public function export(): StreamedResponse
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Equipment Records');
        $sheet->fromArray(self::HEADERS, null, 'A1');

        $rows = [];
        foreach (Computer::orderBy('id')->get() as $item) {
            $rows[] = [$item->asset_tag, 'Computer', $item->computer_name, $item->office, $item->brand, $item->model, $item->serial_number, $item->status, $item->ram, $item->cpu, $item->ssd, $item->hd, $item->mac_address, null, null, null, null, null, null, null, null, null, null, $item->remarks];
        }
        foreach (Printer::orderBy('id')->get() as $item) {
            $rows[] = [$item->asset_tag, 'Printer', $item->printer_name, $item->office, $item->brand, $item->model, $item->serial_number, $item->status, null, null, null, null, null, null, null, null, null, null, null, null, null, null, null, $item->remarks];
        }
        foreach (EquipmentAsset::orderBy('id')->get() as $item) {
            $rows[] = [$item->asset_tag, $item->equipment_type, $item->equipment_name, $item->office, $item->brand, $item->model, $item->serial_number, $item->status, null, null, null, null, null, $item->capacity, $item->interface, $item->memory_type, $item->speed, $item->processor, $item->laptop_ram, $item->laptop_ssd, $item->laptop_hd, $item->screen_size, $item->resolution, $item->remarks];
        }

        $rowNumber = 2;
        foreach ($rows as $row) {
            foreach (array_values($row) as $column => $value) {
                // Write all values as text to preserve serial numbers, MAC addresses and leading zeros.
                $sheet->setCellValueExplicit(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($column + 1) . $rowNumber, (string) ($value ?? ''), DataType::TYPE_STRING);
            }
            $rowNumber++;
        }
        $sheet->freezePane('A2');
        $sheet->getStyle('A1:X1')->getFont()->setBold(true);
        foreach (range('A', 'X') as $column) $sheet->getColumnDimension($column)->setAutoSize(true);

        return response()->streamDownload(function () use ($spreadsheet) {
            (new Xlsx($spreadsheet))->save('php://output');
            $spreadsheet->disconnectWorksheets();
        }, 'equipment-records-' . now()->format('Y-m-d') . '.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function template(): StreamedResponse
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Import Template');
        $sheet->fromArray(self::HEADERS, null, 'A1');
        $sheet->fromArray(['', 'Computer', 'PC-001', 'IT Office', 'Dell', 'OptiPlex', 'SERIAL-001', 'Working', '8GB', 'Intel Core i5', '256GB SSD', '1TB HDD', '00:1A:2B:3C:4D:5E', '', '', '', '', '', '', '', '', '', '', 'Sample record - replace or delete this row'], null, 'A2');
        $sheet->getStyle('A1:X1')->getFont()->setBold(true);
        foreach (range('A', 'X') as $column) $sheet->getColumnDimension($column)->setAutoSize(true);

        return response()->streamDownload(function () use ($spreadsheet) {
            (new Xlsx($spreadsheet))->save('php://output');
            $spreadsheet->disconnectWorksheets();
        }, 'equipment-import-template.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function import(Request $request): RedirectResponse
    {
        $request->validate([
            'equipment_file' => ['required', 'file', 'mimes:xlsx,xls,csv,txt', 'max:5120'],
        ]);

        try {
            $spreadsheet = IOFactory::load($request->file('equipment_file')->getRealPath());
            $sheet = $spreadsheet->getActiveSheet();
            $rows = $sheet->toArray(null, true, true, false);
        } catch (\Throwable $exception) {
            return back()->with('error', 'The file could not be read. Please use the provided Excel template.');
        }

        if (count($rows) < 2) return back()->with('error', 'The spreadsheet does not contain any equipment rows.');

        $headers = array_map(fn ($value) => strtolower(trim((string) $value)), array_shift($rows));
        $expected = array_map(fn ($value) => strtolower($value), self::HEADERS);
        if ($headers !== $expected) {
            return back()->with('error', 'The column headings do not match the template. Download a fresh template and do not rename or reorder its columns.');
        }

        $created = 0;
        $errors = [];
        foreach ($rows as $index => $cells) {
            $line = $index + 2;
            $data = [];
            foreach (self::HEADERS as $column => $header) $data[$header] = trim((string) ($cells[$column] ?? ''));
            if (collect($data)->every(fn ($value) => $value === '')) continue;

            $type = $data['Equipment Type'];
            $name = $data['Equipment Name'];
            $status = $data['Status'];
            $office = $data['Office'];
            $table = match ($type) { 'Computer' => 'computers', 'Printer' => 'printers', default => 'equipment_assets' };

            $rules = [
                'Equipment Type' => ['required', Rule::in(self::TYPES)],
                'Equipment Name' => ['required', 'string', 'max:255'],
                'Office' => ['required', 'string', 'max:255'],
                'Brand' => ['nullable', 'string', 'max:255'],
                'Model' => ['nullable', 'string', 'max:255'],
                'Serial Number' => ['nullable', 'string', 'max:255'],
                'Status' => ['required', Rule::in(self::STATUSES)],
                'Remarks' => ['nullable', 'string', 'max:2000'],
            ];
            $validator = Validator::make($data, $rules);
            if ($validator->fails()) {
                $errors[] = 'Row ' . $line . ': ' . implode(' ', $validator->errors()->all());
                continue;
            }

            $serial = $data['Serial Number'];
            if ($serial !== '' && DB::table($table)->where('serial_number', $serial)->exists()) {
                $errors[] = "Row {$line}: Serial Number '{$serial}' already exists.";
                continue;
            }
            if ($type === 'Computer' && $data['MAC Address'] !== '' && Computer::where('mac_address', $data['MAC Address'])->exists()) {
                $errors[] = "Row {$line}: MAC Address '{$data['MAC Address']}' already exists.";
                continue;
            }

            try {
                DB::transaction(function () use ($type, $data) {
                    $common = [
                        'office' => $data['Office'], 'brand' => $data['Brand'] ?: null,
                        'model' => $data['Model'] ?: null, 'serial_number' => $data['Serial Number'] ?: null,
                        'status' => $data['Status'], 'remarks' => $data['Remarks'] ?: null,
                    ];
                    if ($type === 'Computer') {
                        Computer::create($common + [
                            'computer_name' => $data['Equipment Name'], 'ram' => $data['RAM'] ?: null,
                            'cpu' => $data['CPU'] ?: null, 'ssd' => $data['SSD'] ?: null,
                            'hd' => $data['HDD'] ?: null, 'mac_address' => $data['MAC Address'] ?: null,
                        ]);
                    } elseif ($type === 'Printer') {
                        Printer::create($common + ['printer_name' => $data['Equipment Name']]);
                    } else {
                        EquipmentAsset::create($common + [
                            'equipment_type' => $type, 'equipment_name' => $data['Equipment Name'],
                            'capacity' => $data['Capacity'] ?: null, 'interface' => $data['Interface'] ?: null,
                            'memory_type' => $data['Memory Type'] ?: null, 'speed' => $data['Speed'] ?: null,
                            'processor' => $data['Processor'] ?: null, 'laptop_ram' => $data['Laptop RAM'] ?: null,
                            'laptop_ssd' => $data['Laptop SSD'] ?: null, 'laptop_hd' => $data['Laptop HDD'] ?: null,
                            'screen_size' => $data['Screen Size'] ?: null, 'resolution' => $data['Resolution'] ?: null,
                        ]);
                    }
                });
                $created++;
            } catch (\Throwable $exception) {
                $errors[] = "Row {$line}: Could not save this record. Check for duplicate or invalid values.";
            }
        }

        $spreadsheet->disconnectWorksheets();
        $message = "Import completed: {$created} equipment record(s) added.";
        if ($errors) $message .= ' ' . count($errors) . ' row(s) were skipped. ' . implode(' | ', array_slice($errors, 0, 8));
        return redirect()->route('computers.index')->with($errors ? 'error' : 'success', $message);
    }
}
