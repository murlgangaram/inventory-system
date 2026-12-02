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
    <a href="{{ route('employees.index') }}">Employee Record</a>
    <a href="{{ route('computers.index') }}" class="{{ $equipmentType === 'computer' ? 'active' : '' }}">Computer Record</a>
    <a href="{{ route('printers.index') }}" class="{{ $equipmentType === 'printer' ? 'active' : '' }}">Printer Record</a>
    <a href="{{ route('other-equipment.index') }}">Other Equipment</a>
    <a href="{{ route('assignments.index') }}">Equipment Assignment</a>
</aside>
<main class="main">
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
        <div><div class="text-secondary small mb-1">{{ ucfirst($equipmentType) }} / Equipment Profile</div><h2 class="fw-bold mb-1">{{ in_array($equipmentType, ['computer','printer']) ? ($equipmentType === 'computer' ? $equipment->computer_name : $equipment->printer_name) : $equipment->equipment_name }}</h2><div class="text-secondary">Asset ID: {{ strtoupper(substr($equipmentType,0,3)) }}-{{ str_pad($equipment->id,5,'0',STR_PAD_LEFT) }}</div></div>
        <a href="{{ route($equipmentType === 'computer' ? 'computers.index' : ($equipmentType === 'printer' ? 'printers.index' : 'other-equipment.index')) }}" class="btn btn-outline-secondary">← Back to Records</a>
    </div>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger"><strong>Please review the form:</strong><ul class="mb-0 mt-2">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

    <section class="panel">
        <div class="d-flex justify-content-between align-items-center mb-3"><h5 class="section-title mb-0">Equipment Information</h5><span class="badge {{ $equipment->status === 'Working' ? 'text-bg-success' : ($equipment->status === 'Retired' ? 'text-bg-secondary' : 'text-bg-warning') }}">{{ $equipment->status }}</span></div>
        <div class="row">
            <div class="col-md-4"><div class="label">Equipment Name</div><div class="value">{{ in_array($equipmentType, ['computer','printer']) ? ($equipmentType === 'computer' ? $equipment->computer_name : $equipment->printer_name) : $equipment->equipment_name }}</div></div>
            <div class="col-md-4"><div class="label">Office / Location</div><div class="value">{{ $equipment->office ?: '—' }}</div></div>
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

    <section class="panel">
        <h5 class="section-title mb-3">Current Assignment</h5>
        @if($activeAssignment)
            <div class="row"><div class="col-md-4"><div class="label">Assigned Employee</div><div class="value">{{ $activeAssignment->employee?->full_name ?? 'Employee unavailable' }}</div></div><div class="col-md-4"><div class="label">Employee ID</div><div class="value">{{ $activeAssignment->employee?->user_id_number ?? '—' }}</div></div><div class="col-md-4"><div class="label">Assigned Date</div><div class="value">{{ $activeAssignment->assigned_at?->format('M d, Y') ?? '—' }}</div></div></div>
        @else
            <p class="text-secondary mb-0">This equipment is currently not assigned to an employee.</p>
        @endif
    </section>

    <section class="panel">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <h5 class="section-title mb-0">Equipment History</h5>
            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('assignments.index') }}" class="btn btn-sm btn-outline-primary">Manage Assignments</a>
                <button class="btn btn-sm btn-primary" data-bs-toggle="collapse" data-bs-target="#transferForm">Transfer Equipment</button>
                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="collapse" data-bs-target="#maintenanceForm">Add Maintenance Record</button>
            </div>
        </div>

        <div class="collapse mb-4" id="transferForm">
            <form method="POST" action="{{ route('equipment.transfers.store', ['type'=>$equipmentType,'equipmentId'=>$equipment->id]) }}" class="border rounded-3 p-3">
                @csrf
                <h6 class="fw-bold mb-3">Transfer Equipment</h6>
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label">Equipment</label><input class="form-control" value="{{ in_array($equipmentType, ['computer','printer']) ? ($equipmentType === 'computer' ? $equipment->computer_name : $equipment->printer_name) : $equipment->equipment_name }}" disabled></div>
                    <div class="col-md-6"><label class="form-label">Transfer Date</label><input type="date" name="transferred_at" class="form-control" value="{{ old('transferred_at', now()->toDateString()) }}" required></div>
                    <div class="col-md-6"><label class="form-label">Current Office</label><input class="form-control" value="{{ $equipment->office }}" disabled></div>
                    <div class="col-md-6"><label class="form-label">Transfer To Office</label><input name="to_office" class="form-control" maxlength="255" placeholder="Enter destination office" required></div>
                    <div class="col-md-6"><label class="form-label">Currently Assigned Employee</label><input class="form-control" value="{{ $activeAssignment?->employee?->full_name ?? 'No current employee' }}" disabled></div>
                    <div class="col-md-6"><label class="form-label">New Assigned Employee (optional)</label>
                        <select name="to_employee_id" class="form-select">
                            <option value="">Keep current assigned employee</option>
                            @foreach($employees as $employee)
                                <option value="{{ $employee->id }}" @selected(old('to_employee_id') == $employee->id)>{{ $employee->full_name }}{{ $employee->user_id_number ? ' — '.$employee->user_id_number : '' }}</option>
                            @endforeach
                        </select>
                        <div class="form-text">Choose a different employee only if the equipment will be reassigned during this transfer.</div>
                    </div>
                    <div class="col-12"><label class="form-label">Transfer Remarks</label><textarea name="remarks" class="form-control" rows="2" placeholder="Reason for equipment transfer">{{ old('remarks') }}</textarea></div>
                    <div class="col-12"><button class="btn btn-primary">Save Equipment Transfer</button></div>
                </div>
            </form>
        </div>

        <div class="collapse mb-4" id="maintenanceForm">
            <form method="POST" action="{{ route('equipment.maintenance.store', ['type'=>$equipmentType,'equipmentId'=>$equipment->id]) }}" class="border rounded-3 p-3">@csrf
                <div class="row g-3">
                    <div class="col-md-4"><label class="form-label">Reported Date</label><input type="date" name="reported_at" class="form-control" value="{{ old('reported_at', now()->toDateString()) }}" required></div>
                    <div class="col-md-4"><label class="form-label">Status</label><select name="status" class="form-select" required><option>Open</option><option>In Progress</option><option>Completed</option></select></div>
                    <div class="col-md-4"><label class="form-label">Cost (optional)</label><input type="number" min="0" step="0.01" name="cost" class="form-control" placeholder="0.00"></div>
                    <div class="col-12"><label class="form-label">Issue / Problem</label><textarea name="issue" class="form-control" rows="2" required>{{ old('issue') }}</textarea></div>
                    <div class="col-md-8"><label class="form-label">Action Taken</label><textarea name="action_taken" class="form-control" rows="2"></textarea></div>
                    <div class="col-md-4"><label class="form-label">Completed Date (optional)</label><input type="date" name="completed_at" class="form-control"></div>
                    <div class="col-12"><button class="btn btn-primary">Save Maintenance Record</button></div>
                </div>
            </form>
        </div>

        @php
            $historyItems = collect();
            foreach ($equipment->assignments as $assignment) {
                $historyItems->push(['kind'=>'Assignment','details'=>$assignment->returned_at ? 'Equipment returned' : 'Equipment assigned','employee'=>$assignment->employee?->full_name ?? '—','from_office'=>'—','to_office'=>'—','date'=>$assignment->returned_at ?? $assignment->assigned_at,'remarks'=>$assignment->remarks ?: '—','status'=>$assignment->returned_at ? 'Returned' : 'Assigned']);
            }
            foreach ($equipment->transfers as $transfer) {
                $employeeText = $transfer->toEmployee?->full_name ?? $transfer->fromEmployee?->full_name ?? '—';
                $historyItems->push(['kind'=>'Transfer','details'=>'Equipment transferred','employee'=>$employeeText,'from_office'=>$transfer->from_office ?: '—','to_office'=>$transfer->to_office ?: '—','date'=>$transfer->transferred_at,'remarks'=>$transfer->remarks ?: '—','status'=>'Transferred']);
            }
            foreach ($equipment->maintenanceRecords as $record) {
                $historyItems->push(['kind'=>'Maintenance','details'=>$record->issue,'employee'=>'—','from_office'=>'—','to_office'=>'—','date'=>$record->reported_at,'remarks'=>$record->action_taken ?: '—','status'=>$record->status]);
            }
            $historyItems = $historyItems->sortByDesc('date');
        @endphp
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
        <div class="text-secondary small">Assignments, transfers, and maintenance activities are shown together, newest first.</div>
    </section>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
