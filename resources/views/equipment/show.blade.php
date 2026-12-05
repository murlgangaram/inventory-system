<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Equipment Details | Inventory System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body{background:#f3f6fb;color:#172033;font-family:Arial,sans-serif}.sidebar{position:fixed;inset:0 auto 0 0;width:245px;background:#172033;padding:25px 16px;color:#fff}.sidebar a{display:block;color:#cbd5e1;text-decoration:none;padding:12px 14px;border-radius:8px;margin:5px 0}.sidebar a:hover,.sidebar a.active{background:#2563eb;color:#fff}.main{margin-left:245px;padding:32px}.panel{background:#fff;border:1px solid #e6ebf2;border-radius:13px;padding:22px;margin-bottom:20px}.label{font-size:11px;font-weight:700;color:#718096;text-transform:uppercase;margin-bottom:5px}.value{font-weight:600;margin-bottom:18px;overflow-wrap:anywhere}.section-title{font-size:18px;font-weight:700}.table th{font-size:11px;color:#64748b;white-space:nowrap;background:#f8fafc}.table td{vertical-align:middle}@media(max-width:768px){.sidebar{position:static;width:100%;height:auto}.main{margin:0;padding:16px}}
    </style>
</head>
<body>
<aside class="sidebar">
    <h5 class="fw-bold mb-4">Inventory System</h5>
      <a href="{{ route('dashboard') }}">Dashboard</a>
      <a href="{{ route('computers.index') }}" class="{{ $equipmentType === 'computer' ? 'active' : '' }}">Equipment Record</a>
    {{-- <a href="{{ route('employees.index') }}">Employee Record</a> --}}
</aside>
<main class="main">
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
        <div><div class="text-secondary small mb-1">{{ ucfirst($equipmentType) }} / Equipment Profile</div><h2 class="fw-bold mb-1">{{ in_array($equipmentType, ['computer','printer']) ? ($equipmentType === 'computer' ? $equipment->computer_name : $equipment->printer_name) : $equipment->equipment_name }}</h2><div class="text-secondary">Asset Tag: <strong class="font-monospace text-primary">{{ $equipment->asset_tag }}</strong></div></div>
        <a href="{{ route($equipmentType === 'computer' ? 'computers.index' : ($equipmentType === 'printer' ? 'printers.index' : 'other-equipment.index')) }}" class="btn btn-outline-secondary">← Back to Records</a>
    </div>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger"><strong>Please review the form:</strong><ul class="mb-0 mt-2">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

    <section class="panel">
        <div class="d-flex justify-content-between align-items-center mb-3"><h5 class="section-title mb-0">Equipment Information</h5><span class="badge {{ $equipment->status === 'Working' ? 'text-bg-success' : ($equipment->status === 'Retired' ? 'text-bg-secondary' : 'text-bg-warning') }}">{{ $equipment->status }}</span></div>
        <div class="row">
            <div class="col-md-4"><div class="label">Asset Tag Number</div><div class="value font-monospace text-primary">{{ $equipment->asset_tag }}</div></div>
            <div class="col-md-4"><div class="label">Equipment Name</div><div class="value">{{ in_array($equipmentType, ['computer','printer']) ? ($equipmentType === 'computer' ? $equipment->computer_name : $equipment->printer_name) : $equipment->equipment_name }}</div></div>
            <div class="col-md-4"><div class="label">Brand</div><div class="value">{{ $equipment->brand ?: '—' }}</div></div>
            <div class="col-md-4"><div class="label">Model</div><div class="value">{{ $equipment->model ?: '—' }}</div></div>
            <div class="col-md-4"><div class="label">Serial Number</div><div class="value">{{ $equipment->serial_number ?: '—' }}</div></div>
            @if($equipmentType === 'computer')
                <div class="col-md-4"><div class="label">MAC Address</div><div class="value">{{ $equipment->mac_address ?: '—' }}</div></div>
                <div class="col-md-4"><div class="label">Processor (CPU)</div><div class="value">{{ $equipment->cpu ?: '—' }}</div></div>
                <div class="col-md-4"><div class="label">Memory (RAM)</div><div class="value">{{ $equipment->ram ?: '—' }}</div></div>
                <div class="col-md-4"><div class="label">SSD</div><div class="value">{{ $equipment->ssd ?: '—' }}</div></div>
                <div class="col-md-4"><div class="label">Hard Drive</div><div class="value">{{ $equipment->hd ?: '—' }}</div></div>
            @elseif(in_array($equipmentType, ['laptop','ssd','hdd','ram','monitor']))
                @foreach(['capacity'=>'Capacity','interface'=>'Interface','memory_type'=>'Memory Type','speed'=>'Speed','processor'=>'Processor','laptop_ram'=>'RAM','laptop_ssd'=>'SSD','laptop_hd'=>'HDD','screen_size'=>'Screen Size','resolution'=>'Resolution'] as $field=>$label)
                    @if($equipment->$field)<div class="col-md-4"><div class="label">{{ $label }}</div><div class="value">{{ $equipment->$field }}</div></div>@endif
                @endforeach
            @endif
            <div class="col-12"><div class="label">Remarks</div><div class="value mb-0">{{ $equipment->remarks ?: '—' }}</div></div>
        </div>
    </section>

    @php
        $warrantyDate = $equipment->warranty_expiration_date;
        $warrantyStatus = !$warrantyDate ? 'Not recorded' : ($warrantyDate->lt(now()->startOfDay()) ? 'Expired' : (now()->startOfDay()->diffInDays($warrantyDate, false) <= 30 ? 'Expiring Soon' : 'Active'));
        $warrantyBadge = $warrantyStatus === 'Active' ? 'text-bg-success' : (in_array($warrantyStatus, ['Expired', 'Expiring Soon']) ? 'text-bg-warning' : 'text-bg-secondary');
    @endphp
    <section class="panel" id="purchase-warranty">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <h5 class="section-title mb-0">Purchase and Warranty Information</h5>
            <span class="badge {{ $warrantyBadge }}">Warranty: {{ $warrantyStatus }}</span>
        </div>
        <div class="row g-3 mb-3">
            <div class="col-md-3"><div class="label">Purchase Date</div><div class="value">{{ $equipment->purchase_date?->format('M d, Y') ?? '—' }}</div></div>
            <div class="col-md-3"><div class="label">Supplier / Vendor</div><div class="value">{{ $equipment->supplier ?: '—' }}</div></div>
            <div class="col-md-3"><div class="label">Purchase Price</div><div class="value">{{ $equipment->purchase_price !== null ? '₱'.number_format((float) $equipment->purchase_price, 2) : '—' }}</div></div>
            <div class="col-md-3"><div class="label">Warranty Expiration</div><div class="value">{{ $warrantyDate?->format('M d, Y') ?? '—' }}</div></div>
            @if($equipment->invoice_path)
                <div class="col-12"><div class="label">Invoice / Receipt</div><a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($equipment->invoice_path) }}" target="_blank" rel="noopener">View or download attachment</a></div>
            @else
                <div class="col-12"><div class="label">Invoice / Receipt</div><div class="value">No attachment uploaded</div></div>
            @endif
        </div>
        <form method="POST" action="{{ route('equipment.purchase-warranty.update', ['type' => $equipmentType, 'equipmentId' => $equipment->id]) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-md-3"><label class="form-label">Purchase Date</label><input type="date" name="purchase_date" class="form-control" value="{{ old('purchase_date', $equipment->purchase_date?->format('Y-m-d')) }}"></div>
                <div class="col-md-3"><label class="form-label">Supplier / Vendor</label><input type="text" name="supplier" class="form-control" maxlength="255" value="{{ old('supplier', $equipment->supplier) }}" placeholder="Enter supplier or vendor"></div>
                <div class="col-md-3"><label class="form-label">Purchase Price (₱)</label><input type="number" name="purchase_price" class="form-control" min="0" step="0.01" value="{{ old('purchase_price', $equipment->purchase_price) }}" placeholder="0.00"></div>
                <div class="col-md-3"><label class="form-label">Warranty Expiration</label><input type="date" name="warranty_expiration_date" class="form-control" value="{{ old('warranty_expiration_date', $equipment->warranty_expiration_date?->format('Y-m-d')) }}"></div>
                <div class="col-md-8"><label class="form-label">Invoice / Receipt (PDF, JPG, PNG; max 10 MB)</label><input type="file" name="invoice" class="form-control" accept=".pdf,.jpg,.jpeg,.png"></div>
                <div class="col-md-4 d-flex align-items-end"><button type="submit" class="btn btn-primary w-100">Save Purchase Information</button></div>
            </div>
        </form>
    </section>

    <section class="panel" id="asset-qr">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <div><h5 class="section-title mb-1">Equipment QR Code</h5><div class="small text-secondary">Scan this code to open this equipment profile.</div></div>
            <button type="button" class="btn btn-outline-primary" onclick="window.print()">Print Asset Label</button>
        </div>
        <div class="asset-label border rounded-3 p-3 d-flex align-items-center gap-4" style="max-width:520px">
            <div id="equipmentQrCode" class="bg-white p-2"></div>
            <div>
                <div class="small text-secondary text-uppercase fw-semibold">Inventory Asset Tag</div>
                <div class="fs-4 fw-bold font-monospace">{{ $equipment->asset_tag }}</div>
                <div class="fw-semibold">{{ in_array($equipmentType, ['computer','printer']) ? ($equipmentType === 'computer' ? $equipment->computer_name : $equipment->printer_name) : $equipment->equipment_name }}</div>
                <div class="small text-secondary">{{ ucfirst($equipmentType) }} · {{ $equipment->office }}</div>
                <div class="small text-secondary">Serial: {{ $equipment->serial_number ?: 'Not recorded' }}</div>
            </div>
        </div>
    </section>

   <section class="panel">
    <h5 class="section-title mb-3">Current Assignment</h5>

    @if($activeAssignment)
        <div class="row">
            <div class="col-md-3">
                <div class="label">Assigned Employee</div>
                <div class="value">
                    {{ $activeAssignment->employee?->full_name ?? 'Employee unavailable' }}
                </div>
            </div>

            <div class="col-md-3">
                <div class="label">Employee ID</div>
                <div class="value">
                    {{ $activeAssignment->employee?->user_id_number ?? '—' }}
                </div>
            </div>

            <div class="col-md-3">
                <div class="label">Employee Office</div>
                <div class="value">
                    {{ $activeAssignment->employee?->office ?: 'Not specified' }}
                </div>
            </div>

            <div class="col-md-3">
                <div class="label">Assigned Date</div>
                <div class="value">
                    {{ $activeAssignment->assigned_at?->format('M d, Y') ?? '—' }}
                </div>
            </div>
        </div>
    @else
        <p class="text-secondary mb-0">
            This equipment is currently not assigned to an employee.
        </p>
    @endif
</section>

    <section class="panel">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <h5 class="section-title mb-0">Equipment History</h5>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#manageEquipmentHistoryModal">Manage Equipment History</button>
        </div>

        @php $selectedHistoryAction = old('history_action', ''); @endphp
        <div class="modal fade" id="manageEquipmentHistoryModal" tabindex="-1" aria-labelledby="manageEquipmentHistoryModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <div><h5 class="modal-title fw-bold" id="manageEquipmentHistoryModalLabel">Manage Equipment History</h5><div class="small text-secondary">Choose an activity and complete the corresponding form.</div></div>
                        {{-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> --}}
                    </div>
                    <div class="modal-body">
                        <div class="mb-4">
                            <label for="historyActionSelect" class="form-label fw-semibold">Activity Type <span class="text-danger">*</span></label>
                            <select id="historyActionSelect" class="form-select" required>
                                <option value="" disabled @selected($selectedHistoryAction === '')>Select an activity</option>
                                <option value="assignment" @selected($selectedHistoryAction === 'assignment')>{{ $activeAssignment ? 'Return Equipment' : 'Manage Assignments' }}</option>
                                <option value="transfer" @selected($selectedHistoryAction === 'transfer')>Transfer Equipment</option>
                                <option value="maintenance" @selected($selectedHistoryAction === 'maintenance')>Add Maintenance Record</option>
                            </select>
                        </div>

                        <div id="assignmentActionPanel" class="history-action-panel">
                            @if($activeAssignment)
                                <div class="alert alert-info"><strong>Currently assigned to:</strong> {{ $activeAssignment->employee?->full_name ?? 'Employee unavailable' }}. Choose Return Equipment to close this employee assignment, or Transfer Equipment to move it to another office.</div>
                                <form method="POST" action="{{ route('assignments.return', $activeAssignment) }}">
                                    @csrf<input type="hidden" name="history_action" value="assignment">
                                    <div class="row g-3">
                                        <div class="col-md-4"><label class="form-label">Employee</label><input class="form-control" value="{{ $activeAssignment->employee?->full_name ?? 'Employee unavailable' }}" disabled></div>
                                        <div class="col-md-4"><label class="form-label">Employee Office</label><input class="form-control" value="{{ $activeAssignment->employee?->office ?? 'Office not set' }}" disabled></div>
                                        <div class="col-md-4"><label class="form-label">Return Date <span class="text-danger">*</span></label><input type="date" name="returned_at" class="form-control" value="{{ old('returned_at', now()->toDateString()) }}" required></div>
                                        <div class="col-12"><button type="submit" class="btn btn-primary">Save Equipment Return</button></div>
                                    </div>
                                </form>
                            @else
                                <form method="POST" action="{{ route('equipment.assignment-activity.store', ['type'=>$equipmentType,'equipmentId'=>$equipment->id]) }}">
                                    @csrf<input type="hidden" name="history_action" value="assignment">
                                    <div class="row g-3">
                                        <div class="col-md-4"><label class="form-label">Employee <span class="text-danger">*</span></label><select id="assignmentEmployeeSelect" name="employee_id" class="form-select" required><option value="">Select employee</option>@foreach($employees as $employee)<option value="{{ $employee->id }}" data-office="{{ $employee->office ?? '' }}" @selected(old('employee_id') == $employee->id)>{{ $employee->full_name }}{{ $employee->user_id_number ? ' — '.$employee->user_id_number : '' }}</option>@endforeach</select></div>
                                        <div class="col-md-4"><label class="form-label">Employee Office</label><input id="assignmentEmployeeOffice" class="form-control" value="" placeholder="Select an employee" disabled></div>
                                        <div class="col-md-4"><label class="form-label">Assignment Date <span class="text-danger">*</span></label><input type="date" name="assigned_at" class="form-control" value="{{ old('assigned_at', now()->toDateString()) }}" required></div>
                                        <div class="col-12"><label class="form-label">Assignment Remarks</label><textarea name="remarks" class="form-control" rows="2" maxlength="2000" placeholder="Optional remarks">{{ old('remarks') }}</textarea></div>
                                        <div class="col-12"><button type="submit" class="btn btn-primary">Save Assignment</button></div>
                                    </div>
                                </form>

                            @endif
                        </div>

                        <div id="transferActionPanel" class="history-action-panel d-none">
                            <form method="POST" action="{{ route('equipment.transfers.store', ['type'=>$equipmentType,'equipmentId'=>$equipment->id]) }}">
                                @csrf<input type="hidden" name="history_action" value="transfer">
                                <div class="row g-3">
                                    <div class="col-md-6"><label class="form-label">Equipment</label><input class="form-control" value="{{ in_array($equipmentType, ['computer','printer']) ? ($equipmentType === 'computer' ? $equipment->computer_name : $equipment->printer_name) : $equipment->equipment_name }}" disabled></div>
                                    <div class="col-md-6"><label class="form-label">Transfer Date <span class="text-danger">*</span></label><input type="date" name="transferred_at" class="form-control" value="{{ old('transferred_at', now()->toDateString()) }}" required></div>
                                    <div class="col-md-6"><label class="form-label">Current Office</label><input class="form-control" value="{{ $equipment->office }}" disabled></div>
                                    <div class="col-md-6"><label class="form-label">Transfer To Office <span class="text-danger">*</span></label><input name="to_office" class="form-control" maxlength="255" placeholder="Enter destination office" required></div>
                                    <div class="col-md-6"><label class="form-label">Currently Assigned Employee</label><input class="form-control" value="{{ $activeAssignment?->employee?->full_name ?? 'No current employee' }}" disabled></div>
                                    <div class="col-md-6"><label class="form-label">New Assigned Employee (optional)</label><select name="to_employee_id" class="form-select"><option value="">Keep current assigned employee</option>@foreach($employees as $employee)<option value="{{ $employee->id }}">{{ $employee->full_name }}{{ $employee->user_id_number ? ' — '.$employee->user_id_number : '' }}</option>@endforeach</select><div class="form-text">Choose a different employee only if the equipment will be reassigned during this transfer.</div></div>
                                    <div class="col-12"><label class="form-label">Transfer Remarks</label><textarea name="remarks" class="form-control" rows="2" maxlength="2000" placeholder="Reason for equipment transfer">{{ old('remarks') }}</textarea></div>
                                    <div class="col-12"><button type="submit" class="btn btn-primary">Save Equipment Transfer</button></div>
                                </div>
                            </form>
                        </div>

                        <div id="maintenanceActionPanel" class="history-action-panel d-none">
                            <form method="POST" action="{{ route('equipment.maintenance.store', ['type'=>$equipmentType,'equipmentId'=>$equipment->id]) }}">@csrf<input type="hidden" name="history_action" value="maintenance">
                                <div class="row g-3">
                                    <div class="col-md-4"><label class="form-label">Reported Date <span class="text-danger">*</span></label><input type="date" name="reported_at" class="form-control" value="{{ old('reported_at', now()->toDateString()) }}" required></div>
                                    <div class="col-md-4"><label class="form-label">Status <span class="text-danger">*</span></label><select name="status" class="form-select" required><option value="Open">Open</option><option value="In Progress">In Progress</option><option value="Completed">Completed</option></select></div>
                                    <div class="col-md-4"><label class="form-label">Cost (optional)</label><input type="number" min="0" step="0.01" name="cost" class="form-control" placeholder="0.00"></div>
                                    <div class="col-12"><label class="form-label">Issue / Problem <span class="text-danger">*</span></label><textarea name="issue" class="form-control" rows="2" maxlength="2000" required>{{ old('issue') }}</textarea></div>
                                    <div class="col-md-8"><label class="form-label">Action Taken</label><textarea name="action_taken" class="form-control" rows="2" maxlength="2000"></textarea></div>
                                    <div class="col-md-4"><label class="form-label">Completed Date (optional)</label><input type="date" name="completed_at" class="form-control"></div>
                                    <div class="col-12"><button type="submit" class="btn btn-primary">Save Maintenance Record</button></div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button></div>
                </div>
            </div>
        </div>

        @php
            $historyItems = collect();
            foreach ($equipment->assignments as $assignment) {
                $historyItems->push([
                    'kind' => 'Assignment',
                    'details' => $assignment->returned_at ? 'Equipment returned' : 'Equipment assigned',
                    'employee' => $assignment->employee?->full_name ?? '—',
                    'from_office' => '—',
                    'to_office' => '—',
                    'date' => $assignment->returned_at ?? $assignment->assigned_at,
                    'remarks' => $assignment->remarks ?: '—',
                    'status' => $assignment->returned_at ? 'Returned' : 'Assigned',
                ]);
            }

            // Include office transfers in the same Equipment History table.
            foreach ($equipment->transfers as $transfer) {
                $fromEmployeeName = $transfer->fromEmployee?->full_name ?? 'Unassigned';
                $toEmployeeName = $transfer->toEmployee?->full_name ?? 'Unassigned';
                $employeeName = $fromEmployeeName === $toEmployeeName
                    ? $toEmployeeName
                    : $fromEmployeeName . ' → ' . $toEmployeeName;
                $historyItems->push([
                    'kind' => 'Transfer',
                    'details' => 'Equipment transferred',
                    'employee' => $employeeName,
                    'from_office' => $transfer->from_office ?: '—',
                    'to_office' => $transfer->to_office ?: '—',
                    'date' => $transfer->transferred_at,
                    'remarks' => $transfer->remarks ?: '—',
                    'status' => 'Transferred',
                ]);
            }
            $historyItems = $historyItems->sortByDesc('date');

            // Apply the Equipment History search and filters.
            $historySearch = trim((string) request('search', ''));
            $historyActivity = request('activity', '');
            $historyOffice = request('office', '');
            $historyStatus = request('status', '');

            $historyOffices = $historyItems
                ->flatMap(fn ($item) => [$item['from_office'], $item['to_office']])
                ->filter(fn ($office) => $office !== '—' && filled($office))
                ->unique()
                ->sort()
                ->values();

            $historyItems = $historyItems->filter(function ($item) use ($historySearch, $historyActivity, $historyOffice, $historyStatus) {
                $searchable = implode(' ', [
                    $item['kind'],
                    $item['details'],
                    $item['employee'],
                    $item['from_office'],
                    $item['to_office'],
                    $item['remarks'],
                    $item['status'],
                ]);

                $matchesSearch = $historySearch === ''
                    || str_contains(mb_strtolower($searchable), mb_strtolower($historySearch));
                $matchesActivity = $historyActivity === '' || $item['kind'] === $historyActivity;
                $matchesOffice = $historyOffice === ''
                    || $item['from_office'] === $historyOffice
                    || $item['to_office'] === $historyOffice;
                $matchesStatus = $historyStatus === '' || $item['status'] === $historyStatus;

                return $matchesSearch && $matchesActivity && $matchesOffice && $matchesStatus;
            })->values();
        @endphp

     <form method="GET" action="{{ route('equipment.show', ['type' => $equipmentType, 'equipmentId' => $equipment->id]) }}" class="p-3 mb-3">
            <div class="row g-3 align-items-end">
                <div class="col-lg-4 col-md-6">
                    <label for="historySearch" class="form-label fw-semibold small">Search history</label>
                    <input id="historySearch" type="search" name="search" class="form-control"
                        value="{{ $historySearch }}"
                        placeholder="Details, employee, office, remarks...">
                </div>
                <div class="col-lg-2 col-md-6">
                    <label for="historyActivity" class="form-label fw-semibold small">Activity Type</label>
                    <select id="historyActivity" name="activity" class="form-select">
                        <option value="">All activities</option>
                        @foreach(['Assignment', 'Transfer'] as $activity)
                            <option value="{{ $activity }}" @selected($historyActivity === $activity)>{{ $activity }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-2 col-md-6">
                    <label for="historyOffice" class="form-label fw-semibold small">Office</label>
                    <select id="historyOffice" name="office" class="form-select">
                        <option value="">All offices</option>
                        @foreach($historyOffices as $office)
                            <option value="{{ $office }}" @selected($historyOffice === $office)>{{ $office }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-2 col-md-6">
                    <label for="historyStatus" class="form-label fw-semibold small">Status</label>
                    <select id="historyStatus" name="status" class="form-select">
                        <option value="">All statuses</option>
                        @foreach(['Assigned', 'Returned', 'Transferred'] as $status)
                            <option value="{{ $status }}" @selected($historyStatus === $status)>{{ $status }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-2 col-md-12 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">Filter</button>
                    <a href="{{ route('equipment.show', ['type' => $equipmentType, 'equipmentId' => $equipment->id]) }}" class="btn btn-outline-secondary">Reset</a>
                </div>

        </form>
           <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="text-secondary small">Showing {{ $historyItems->count() }} history {{ $historyItems->count() === 1 ? 'record' : 'records' }}.</span>
                <span class="text-secondary small">10 records per page</span>
            </div>


        <div class="table-responsive">
            <table class="table table-hover">
                <thead><tr><th>ACTIVITY</th><th>DETAILS</th><th>EMPLOYEE</th><th>FROM OFFICE</th><th>TO OFFICE</th><th>DATE</th><th>REMARKS</th><th>STATUS</th></tr></thead>
                <tbody>
                @forelse($historyItems as $item)
                    <tr>
                        <td><span class="badge {{ $item['kind'] === 'Transfer' ? 'text-bg-info' : ($item['kind'] === 'Maintenance' ? 'text-bg-warning' : 'text-bg-primary') }}">{{ $item['kind'] }}</span></td>
                        <td>{{ $item['details'] }}</td><td>{{ $item['employee'] }}</td><td>{{ $item['from_office'] }}</td><td>{{ $item['to_office'] }}</td>
                        <td>{{ $item['date']?->format('M d, Y') ?? '—' }}</td><td>{{ $item['remarks'] }}</td>
                        <td><span class="badge {{ in_array($item['status'], ['Assigned','Completed','Transferred']) ? 'text-bg-success' : ($item['status'] === 'Returned' ? 'text-bg-secondary' : 'text-bg-warning') }}">{{ $item['status'] }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-secondary py-4">No equipment history recorded.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="text-secondary small">Assignments, returns, and transfers are shown together, newest first.</div>
    </section>
</main>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const qrElement = document.getElementById('equipmentQrCode');
    if (qrElement && window.QRCode) {
        new QRCode(qrElement, {
            text: @json(route('equipment.show', ['type' => $equipmentType, 'equipmentId' => $equipment->id])),
            width: 150,
            height: 150,
            correctLevel: QRCode.CorrectLevel.M
        });
    } else if (qrElement) {
        qrElement.innerHTML = '<span class="small text-danger">QR code library unavailable. Check your internet connection.</span>';
    }
});
</script>
<style>
@media print {
    body * { visibility: hidden !important; }
    #asset-qr, #asset-qr * { visibility: visible !important; }
    #asset-qr { position: absolute !important; left: 0 !important; top: 0 !important; width: 100% !important; border: 0 !important; box-shadow: none !important; }
    #asset-qr button { display: none !important; }
    #asset-qr .asset-label { border: 1px solid #333 !important; }
    @page { size: A4; margin: 15mm; }
}
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
(function () {
    const selector = document.getElementById('historyActionSelect');
    const panels = {
        assignment: document.getElementById('assignmentActionPanel'),
        transfer: document.getElementById('transferActionPanel'),
        maintenance: document.getElementById('maintenanceActionPanel')
    };
    function showSelectedPanel() {
        Object.entries(panels).forEach(([key, panel]) => {
            const isActive = key === selector.value;
            panel.classList.toggle('d-none', !isActive);

            // Hidden forms must not participate in browser validation or submission.
            panel.querySelectorAll('input, select, textarea, button').forEach((control) => {
                control.disabled = !isActive;
            });
        });
    }
    selector.addEventListener('change', showSelectedPanel);
    showSelectedPanel();

    // Show the selected employee's office in the assignment form.
    const employeeSelect = document.getElementById('assignmentEmployeeSelect');
    const employeeOffice = document.getElementById('assignmentEmployeeOffice');
    function updateEmployeeOffice() {
        if (!employeeSelect || !employeeOffice) return;
        const selectedOption = employeeSelect.options[employeeSelect.selectedIndex];
        const office = selectedOption ? (selectedOption.dataset.office || '') : '';
        employeeOffice.value = office || (employeeSelect.value ? 'Office not set' : '');
        employeeOffice.placeholder = employeeSelect.value ? '' : 'Select an employee';
    }
    if (employeeSelect && employeeOffice) {
        employeeSelect.addEventListener('change', updateEmployeeOffice);
        updateEmployeeOffice();
    }

    @if($errors->any())
        bootstrap.Modal.getOrCreateInstance(document.getElementById('manageEquipmentHistoryModal')).show();
    @endif
})();
</script>
</body></html>
