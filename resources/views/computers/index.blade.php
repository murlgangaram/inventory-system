<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Computer Record | Inventory System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --navy: #172033;
            --blue: #2563eb;
            --bg: #f3f6fb;
            --muted: #718096;
            --line: #e6ebf2;
        }

        body {
            margin: 0;
            background: var(--bg);
            font-family: Arial, sans-serif;
            color: var(--navy);
        }

        .sidebar {
            position: fixed;
            width: 250px;
            height: 100vh;
            background: var(--navy);
            padding: 25px 15px;
            color: white;
        }

        .sidebar h4 {
            font-size: 20px;
            margin: 0 10px 35px;
        }

        .sidebar a {
            display: block;
            color: #cbd5e1;
            text-decoration: none;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 7px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: var(--blue);
            color: white;
        }

        .main {
            margin-left: 250px;
            padding: 35px;
        }

        .content-card {
            background: white;
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 18px rgba(23, 32, 51, .04);
        }

        .search-box {
            max-width: 380px;
        }

        .table th {
            color: var(--muted);
            font-size: 12px;
            white-space: nowrap;
        }

        .table td {
            vertical-align: middle;
            font-size: 14px;
        }

        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            background: #eaf2ff;
            color: #2563eb;
        }

        @media (max-width: 768px) {
            .sidebar {
                position: static;
                width: 100%;
                height: auto;
            }

            .main {
                margin-left: 0;
                padding: 15px;
            }
        }
    </style>
</head>

<body>

<div class="sidebar">
    <h4>Inventory System</h4>

    <a href="{{ route('employees.index') }}">Employee Record</a>
    <a href="{{ route('computers.index') }}" class="active">Computer Record</a>
</div>

<div class="main">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Equipment Record</h2>
            <p class="text-secondary mb-0">Manage computers, printers, laptops, SSDs, HDDs, RAM and monitors in one place.</p>
        </div>

        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addComputerModal">+ Add Equipment</button>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please correct the following:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    <div class="row g-3 mb-4">
        <div class="col-6 col-xl"><div class="content-card h-100"><div class="text-secondary small">Total Equipment</div><div class="fs-3 fw-bold">{{ number_format($totalEquipmentCount) }}</div></div></div>
        <div class="col-6 col-xl"><div class="content-card h-100"><div class="text-secondary small">Working</div><div class="fs-3 fw-bold text-success">{{ number_format($stats['working']) }}</div></div></div>
        <div class="col-6 col-xl"><div class="content-card h-100"><div class="text-secondary small">For Maintenance</div><div class="fs-3 fw-bold text-warning">{{ number_format($stats['maintenance']) }}</div></div></div>
        <div class="col-6 col-xl"><div class="content-card h-100"><div class="text-secondary small">For Checking</div><div class="fs-3 fw-bold text-info">{{ number_format($stats['checking']) }}</div></div></div>
        <div class="col-6 col-xl"><div class="content-card h-100"><div class="text-secondary small">Retired</div><div class="fs-3 fw-bold text-secondary">{{ number_format($stats['retired']) }}</div></div></div>
    </div>

    <div class="content-card">
        <form method="GET" action="{{ route('computers.index') }}" class="row g-2 align-items-end mb-4">
            <div class="col-12 col-lg-5">
                <label class="form-label small fw-semibold">Search equipment</label>
                <input type="text" name="search" class="form-control"
                       placeholder="Name, type, brand, model, serial number, office, assigned employee..."
                       value="{{ $search }}">
            </div>
            <div class="col-6 col-lg-3">
                <label class="form-label small fw-semibold">Office</label>
                <select name="office" class="form-select">
                    <option value="">All offices</option>
                    @foreach($offices as $officeOption)
                        <option value="{{ $officeOption }}" @selected($office === $officeOption)>{{ $officeOption }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-lg-2">
                <label class="form-label small fw-semibold">Status</label>
                <select name="status" class="form-select">
                    <option value="">All statuses</option>
                    @foreach(['Working', 'For Maintenance', 'For Checking', 'Retired'] as $statusOption)
                        <option value="{{ $statusOption }}" @selected($status === $statusOption)>{{ $statusOption }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-lg-1 d-grid"><button class="btn btn-primary">Filter</button></div>
            <div class="col-6 col-lg-1 d-grid"><a href="{{ route('computers.index') }}" class="btn btn-outline-secondary">Reset</a></div>
        </form>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="text-secondary small">Showing {{ $allEquipment->firstItem() ?? 0 }}–{{ $allEquipment->lastItem() ?? 0 }} of {{ $allEquipment->total() }} equipment records</span>
            <span class="text-secondary small">10 records per page</span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>TYPE</th>
                        <th>EQUIPMENT NAME</th>
                        <th>OFFICE</th>
                        <th>BRAND / MODEL</th>
                        <th>SERIAL NUMBER</th>
                        <th>ASSIGNED USER</th>
                        <th>STATUS</th>
                        <th>ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($allEquipment as $row)
                        @php
                            $item = $row['item'];
                            $assignedEmployee = optional($item->activeAssignments()->with('employee')->first()?->employee)->full_name;
                        @endphp
                        <tr>
                            <td><span class="badge text-bg-info">{{ $row['kind'] }}</span></td>
                            <td class="fw-semibold">{{ $row['name'] }}</td>
                            <td>{{ $item->office }}</td>
                            <td>{{ trim(($item->brand ?? '') . ' ' . ($item->model ?? '')) ?: '—' }}</td>
                            <td>{{ $item->serial_number ?: '—' }}</td>
                            <td>{{ $assignedEmployee ?: '—' }}</td>
                            <td>
                                <span class="badge rounded-pill
                                    @class([
                                        'text-bg-success' => $item->status === 'Working',
                                        'text-bg-warning' => $item->status === 'For Maintenance',
                                        'text-bg-info' => $item->status === 'For Checking',
                                        'text-bg-secondary' => $item->status === 'Retired',
                                    ])">{{ $item->status }}</span>
                            </td>
                            <td class="text-nowrap">
                                <a href="{{ route('equipment.show', ['type' => $row['type'], 'equipmentId' => $item->id]) }}" class="btn btn-sm btn-outline-secondary">View</a>
                                @if($row['kind'] === 'Computer')
                                    <button type="button" class="btn btn-sm btn-outline-primary edit-computer"
                                        data-bs-toggle="modal" data-bs-target="#editComputerModal"
                                        data-id="{{ $item->id }}" data-name="{{ $item->computer_name }}"
                                        data-office="{{ $item->office }}" data-ram="{{ $item->ram }}"
                                        data-cpu="{{ $item->cpu }}" data-ssd="{{ $item->ssd }}"
                                        data-hd="{{ $item->hd }}" data-brand="{{ $item->brand }}"
                                        data-model="{{ $item->model }}" data-serial="{{ $item->serial_number }}"
                                        data-mac="{{ $item->mac_address }}" data-status="{{ $item->status }}"
                                        data-remarks="{{ $item->remarks }}">Edit</button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-secondary py-5">No equipment records found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $allEquipment->links() }}</div>
    </div>
</div>

{{-- UNIFIED ADD EQUIPMENT MODAL --}}
<div class="modal fade" id="addComputerModal" tabindex="-1" aria-labelledby="addEquipmentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <form method="POST" action="{{ route('computers.store') }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="addEquipmentModalLabel">Add Equipment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Equipment Type *</label>
                            <select name="equipment_type" id="unifiedEquipmentType" class="form-select" required>
                                <option value="Computer" @selected(old('equipment_type', 'Computer') === 'Computer')>Computer</option>
                                <option value="Printer" @selected(old('equipment_type') === 'Printer')>Printer</option>
                                <option value="Laptop" @selected(old('equipment_type') === 'Laptop')>Laptop</option>
                                <option value="SSD" @selected(old('equipment_type') === 'SSD')>SSD</option>
                                <option value="HDD" @selected(old('equipment_type') === 'HDD')>HDD</option>
                                <option value="RAM" @selected(old('equipment_type') === 'RAM')>RAM</option>
                                <option value="Monitor" @selected(old('equipment_type') === 'Monitor')>Monitor</option>
                            </select>
                        </div>
                        <div class="col-md-4 equipment-name-field" data-for="Computer">
                            <label class="form-label">Computer Name *</label>
                            <input type="text" name="computer_name" class="form-control" value="{{ old('computer_name') }}" data-required-for="Computer">
                        </div>
                        <div class="col-md-4 equipment-name-field" data-for="Printer" style="display:none">
                            <label class="form-label">Printer Name *</label>
                            <input type="text" name="printer_name" class="form-control" value="{{ old('printer_name') }}" data-required-for="Printer">
                        </div>
                        <div class="col-md-4 equipment-name-field" data-for="Laptop,SSD,HDD,RAM,Monitor" style="display:none">
                            <label class="form-label">Equipment Name *</label>
                            <input type="text" name="equipment_name" class="form-control" value="{{ old('equipment_name') }}" data-required-for="Other">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Office *</label>
                            <input type="text" name="office" class="form-control" value="{{ old('office') }}" required>
                        </div>

                        {{-- Computer-specific specifications --}}
                        <div class="col-md-6 type-field" data-for="Computer"><label class="form-label">RAM</label><input type="text" name="ram" class="form-control" placeholder="e.g. 8GB" value="{{ old('ram') }}"></div>
                        <div class="col-md-6 type-field" data-for="Computer"><label class="form-label">CPU</label><input type="text" name="cpu" class="form-control" placeholder="e.g. Intel Core i5" value="{{ old('cpu') }}"></div>
                        <div class="col-md-6 type-field" data-for="Computer"><label class="form-label">SSD</label><input type="text" name="ssd" class="form-control" placeholder="e.g. 256GB" value="{{ old('ssd') }}"></div>
                        <div class="col-md-6 type-field" data-for="Computer"><label class="form-label">HDD</label><input type="text" name="hd" class="form-control" placeholder="e.g. 1TB" value="{{ old('hd') }}"></div>
                        <div class="col-md-6 type-field" data-for="Computer"><label class="form-label">MAC Address</label><input type="text" name="mac_address" class="form-control" value="{{ old('mac_address') }}"></div>

                        {{-- Laptop specifications --}}
                        <div class="col-md-6 type-field" data-for="Laptop" style="display:none"><label class="form-label">Processor</label><input name="processor" class="form-control" placeholder="e.g. Intel Core i5" value="{{ old('processor') }}"></div>
                        <div class="col-md-6 type-field" data-for="Laptop" style="display:none"><label class="form-label">RAM</label><input name="laptop_ram" class="form-control" placeholder="e.g. 16GB DDR4" value="{{ old('laptop_ram') }}"></div>
                        <div class="col-md-6 type-field" data-for="Laptop" style="display:none"><label class="form-label">SSD</label><input name="laptop_ssd" class="form-control" placeholder="e.g. 512GB NVMe" value="{{ old('laptop_ssd') }}"></div>
                        <div class="col-md-6 type-field" data-for="Laptop" style="display:none"><label class="form-label">HDD</label><input name="laptop_hd" class="form-control" placeholder="e.g. 1TB" value="{{ old('laptop_hd') }}"></div>

                        {{-- Individually tracked component specifications --}}
                        <div class="col-md-6 type-field" data-for="SSD,HDD,RAM" style="display:none"><label class="form-label">Capacity</label><input name="capacity" class="form-control" placeholder="e.g. 512GB, 1TB" value="{{ old('capacity') }}"></div>
                        <div class="col-md-6 type-field" data-for="SSD,HDD" style="display:none"><label class="form-label">Interface</label><input name="interface" class="form-control" placeholder="e.g. SATA, NVMe" value="{{ old('interface') }}"></div>
                        <div class="col-md-6 type-field" data-for="RAM" style="display:none"><label class="form-label">Memory Type</label><input name="memory_type" class="form-control" placeholder="e.g. DDR4, DDR5" value="{{ old('memory_type') }}"></div>
                        <div class="col-md-6 type-field" data-for="RAM" style="display:none"><label class="form-label">Speed</label><input name="speed" class="form-control" placeholder="e.g. 3200MHz" value="{{ old('speed') }}"></div>

                        {{-- Monitor specifications --}}
                        <div class="col-md-6 type-field" data-for="Monitor" style="display:none"><label class="form-label">Screen Size</label><input name="screen_size" class="form-control" placeholder="e.g. 24 inches" value="{{ old('screen_size') }}"></div>
                        <div class="col-md-6 type-field" data-for="Monitor" style="display:none"><label class="form-label">Resolution</label><input name="resolution" class="form-control" placeholder="e.g. 1920 × 1080" value="{{ old('resolution') }}"></div>

                        <div class="col-md-4"><label class="form-label">Brand</label><input name="brand" class="form-control" value="{{ old('brand') }}"></div>
                        <div class="col-md-4"><label class="form-label">Model</label><input name="model" class="form-control" value="{{ old('model') }}"></div>
                        <div class="col-md-4"><label class="form-label">Serial Number</label><input name="serial_number" class="form-control" value="{{ old('serial_number') }}"></div>
                        <div class="col-md-4"><label class="form-label">Status *</label><select name="status" class="form-select" required>@foreach(['Working','For Maintenance','For Checking','Retired'] as $st)<option value="{{ $st }}" @selected(old('status', 'Working') === $st)>{{ $st }}</option>@endforeach</select></div>
                        <div class="col-12"><label class="form-label">Remarks</label><textarea name="remarks" class="form-control" rows="3">{{ old('remarks') }}</textarea></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Equipment</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- EDIT COMPUTER MODAL --}}
<div class="modal fade" id="editComputerModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">

            <form method="POST" id="editComputerForm">
                @csrf
                @method('PUT')

                <div class="modal-header">
                    <h5 class="modal-title">Edit Computer</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">Computer Name *</label>
                            <input type="text" name="computer_name" id="edit_name" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Office *</label>
                            <input type="text" name="office" id="edit_office" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">RAM</label>
                            <input type="text" name="ram" id="edit_ram" class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">CPU</label>
                            <input type="text" name="cpu" id="edit_cpu" class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">SSD</label>
                            <input type="text" name="ssd" id="edit_ssd" class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">HDD</label>
                            <input type="text" name="hd" id="edit_hd" class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Brand</label>
                            <input type="text" name="brand" id="edit_brand" class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Model</label>
                            <input type="text" name="model" id="edit_model" class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Serial Number</label>
                            <input type="text" name="serial_number" id="edit_serial" class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">MAC Address</label>
                            <input type="text" name="mac_address" id="edit_mac" class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Status *</label>
                            <select name="status" id="edit_status" class="form-select" required>
                                <option value="Working">Working</option>
                                <option value="For Maintenance">For Maintenance</option>
                                <option value="For Checking">For Checking</option>
                                <option value="Retired">Retired</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Remarks</label>
                            <textarea name="remarks" id="edit_remarks" class="form-control" rows="3"></textarea>
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Computer</button>
                </div>

            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    const equipmentTypeSelect = document.getElementById('unifiedEquipmentType');
    if (equipmentTypeSelect) {
        const updateEquipmentFields = () => {
            const selectedType = equipmentTypeSelect.value;
            document.querySelectorAll('#addComputerModal .type-field, #addComputerModal .equipment-name-field').forEach(field => {
                const allowed = (field.dataset.for || '').split(',');
                const visible = allowed.includes(selectedType);
                field.style.display = visible ? '' : 'none';
                field.querySelectorAll('input, select, textarea').forEach(input => {
                    if (input.dataset.requiredFor) input.required =
                        (input.dataset.requiredFor === 'Computer' && selectedType === 'Computer') ||
                        (input.dataset.requiredFor === 'Printer' && selectedType === 'Printer') ||
                        (input.dataset.requiredFor === 'Other' && !['Computer', 'Printer'].includes(selectedType));
                });
            });
        };
        equipmentTypeSelect.addEventListener('change', updateEquipmentFields);
        updateEquipmentFields();
    }
    @if($errors->any())
        new bootstrap.Modal(document.getElementById('addComputerModal')).show();
    @endif
    document.querySelectorAll('.edit-computer').forEach(button => {
        button.addEventListener('click', function () {
            const id = this.dataset.id;

            document.getElementById('editComputerForm').action =
                "{{ url('/computers') }}/" + id;

            document.getElementById('edit_name').value = this.dataset.name || '';
            document.getElementById('edit_office').value = this.dataset.office || '';
            document.getElementById('edit_ram').value = this.dataset.ram || '';
            document.getElementById('edit_cpu').value = this.dataset.cpu || '';
            document.getElementById('edit_ssd').value = this.dataset.ssd || '';
            document.getElementById('edit_hd').value = this.dataset.hd || '';
            document.getElementById('edit_brand').value = this.dataset.brand || '';
            document.getElementById('edit_model').value = this.dataset.model || '';
            document.getElementById('edit_serial').value = this.dataset.serial || '';
            document.getElementById('edit_mac').value = this.dataset.mac || '';
            document.getElementById('edit_status').value = this.dataset.status || 'Working';
            document.getElementById('edit_remarks').value = this.dataset.remarks || '';
        });
    });
</script>

</body>
</html>
