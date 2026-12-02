
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Printer Record | Inventory System</title>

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
            white-space: nowrap;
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
    <a href="{{ route('computers.index') }}">Computer Record</a>
    <a href="{{ route('printers.index') }}" class="active">Printer Record</a>
</div>

<div class="main">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Printer Record</h2>
            <p class="text-secondary mb-0">Manage and monitor registered printers.</p>
        </div>

        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPrinterModal">
            + Add Printer
        </button>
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
        <div class="col-6 col-xl"><div class="content-card h-100"><div class="text-secondary small">Total Printers</div><div class="fs-3 fw-bold">{{ number_format($stats['total']) }}</div></div></div>
        <div class="col-6 col-xl"><div class="content-card h-100"><div class="text-secondary small">Working</div><div class="fs-3 fw-bold text-success">{{ number_format($stats['working']) }}</div></div></div>
        <div class="col-6 col-xl"><div class="content-card h-100"><div class="text-secondary small">For Maintenance</div><div class="fs-3 fw-bold text-warning">{{ number_format($stats['maintenance']) }}</div></div></div>
        <div class="col-6 col-xl"><div class="content-card h-100"><div class="text-secondary small">For Checking</div><div class="fs-3 fw-bold text-info">{{ number_format($stats['checking']) }}</div></div></div>
        <div class="col-6 col-xl"><div class="content-card h-100"><div class="text-secondary small">Retired</div><div class="fs-3 fw-bold text-secondary">{{ number_format($stats['retired']) }}</div></div></div>
    </div>

    <div class="content-card">


        <div class="d-flex flex-wrap gap-2 mb-3">
            <a class="btn btn-sm btn-primary" href="{{ route('computers.index') }}">Computers</a>
            <a class="btn btn-sm btn-outline-primary" href="{{ route('printers.index') }}">Printers</a>
        </div>

        <form method="GET" action="{{ route('printers.index') }}" class="row g-2 align-items-end mb-4">
            <div class="col-12 col-lg-5">
                <label class="form-label small fw-semibold">Search equipment</label>
                <input type="text" name="search" class="form-control"
                       placeholder="Name, brand, model, serial number, office, assigned employee..."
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
            <div class="col-6 col-lg-1 d-grid"><a href="{{ route('printers.index') }}" class="btn btn-outline-secondary">Reset</a></div>
        </form>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="text-secondary small">Showing {{ $printers->firstItem() ?? 0 }}–{{ $printers->lastItem() ?? 0 }} of {{ $printers->total() }} records</span>
            <span class="text-secondary small">10 records per page</span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th><a class="text-decoration-none text-reset" href="{{ request()->fullUrlWithQuery(['sort' => 'printer_name', 'direction' => ($sort === 'printer_name' && $direction === 'asc') ? 'desc' : 'asc']) }}">PRINTER NAME ↕</a></th>
                        <th><a class="text-decoration-none text-reset" href="{{ request()->fullUrlWithQuery(['sort' => 'office', 'direction' => ($sort === 'office' && $direction === 'asc') ? 'desc' : 'asc']) }}">OFFICE ↕</a></th>
                        <th>BRAND / MODEL</th>
                        <th><a class="text-decoration-none text-reset" href="{{ request()->fullUrlWithQuery(['sort' => 'serial_number', 'direction' => ($sort === 'serial_number' && $direction === 'asc') ? 'desc' : 'asc']) }}">SERIAL NUMBER ↕</a></th>
                        <th>ASSIGNED USER</th>
                        <th><a class="text-decoration-none text-reset" href="{{ request()->fullUrlWithQuery(['sort' => 'status', 'direction' => ($sort === 'status' && $direction === 'asc') ? 'desc' : 'asc']) }}">STATUS ↕</a></th>
                        <th>REMARKS</th>
                        <th>ACTIONS</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($printers as $printer)
                        <tr>
                            <td class="fw-semibold">{{ $printer->printer_name }}</td>
                            <td>{{ $printer->office }}</td>
                            <td>{{ $printer->brand }} {{ $printer->model }}</td>
                            <td>{{ $printer->serial_number ?: '—' }}</td>
                            <td>{{ optional($printer->activeAssignments()->with('employee')->first()?->employee)->full_name ?? '—' }}</td>
                            <td>
                                <span class="badge rounded-pill
                                    @class([
                                        'text-bg-success' => $printer->status === 'Working',
                                        'text-bg-warning' => $printer->status === 'For Maintenance',
                                        'text-bg-info' => $printer->status === 'For Checking',
                                        'text-bg-secondary' => $printer->status === 'Retired',
                                    ])">{{ $printer->status }}</span>
                            </td>
                            <td>{{ $printer->remarks ?: '—' }}</td>

                            <td class="text-nowrap">
                                <a href="{{ route('equipment.show', ['type' => 'printer', 'equipmentId' => $printer->id]) }}" class="btn btn-sm btn-outline-secondary">View</a>
                                <button
                                    type="button"
                                    class="btn btn-sm btn-outline-primary edit-printer"
                                    data-bs-toggle="modal"
                                    data-bs-target="#editPrinterModal"
                                    data-id="{{ $printer->id }}"
                                    data-name="{{ $printer->printer_name }}"
                                    data-office="{{ $printer->office }}"
                                    data-brand="{{ $printer->brand }}"
                                    data-model="{{ $printer->model }}"
                                    data-serial="{{ $printer->serial_number }}"
                                    data-status="{{ $printer->status }}"
                                    data-remarks="{{ $printer->remarks }}"
                                >
                                    Edit
                                </button>

                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-secondary py-5">
                                No printer records found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $printers->links() }}
        </div>

    </div>
</div>

{{-- ADD PRINTER MODAL --}}
<div class="modal fade" id="addPrinterModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">

            <form method="POST" action="{{ route('printers.store') }}">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Add Printer</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">Printer Name *</label>
                            <input type="text" name="printer_name" class="form-control" required
                                   placeholder="e.g. ADMIN-PRINTER-001">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Office *</label>
                            <input type="text" name="office" class="form-control" required
                                   placeholder="Enter office">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Brand</label>
                            <input type="text" name="brand" class="form-control"
                                   placeholder="e.g. HP, Epson, Canon">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Model</label>
                            <input type="text" name="model" class="form-control"
                                   placeholder="Enter printer model">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Serial Number</label>
                            <input type="text" name="serial_number" class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Status *</label>
                            <select name="status" class="form-select" required>
                                <option value="Working">Working</option>
                                <option value="For Maintenance">For Maintenance</option>
                                <option value="For Checking">For Checking</option>
                                <option value="Retired">Retired</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Remarks</label>
                            <textarea name="remarks" class="form-control" rows="3"
                                      placeholder="Additional information..."></textarea>
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Cancel
                    </button>
                    <button type="submit" class="btn btn-primary">Save Printer</button>
                </div>

            </form>
        </div>
    </div>
</div>

{{-- EDIT PRINTER MODAL --}}
<div class="modal fade" id="editPrinterModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">

            <form method="POST" id="editPrinterForm">
                @csrf
                @method('PUT')

                <div class="modal-header">
                    <h5 class="modal-title">Edit Printer</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">Printer Name *</label>
                            <input type="text" name="printer_name" id="edit_printer_name"
                                   class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Office *</label>
                            <input type="text" name="office" id="edit_printer_office"
                                   class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Brand</label>
                            <input type="text" name="brand" id="edit_printer_brand"
                                   class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Model</label>
                            <input type="text" name="model" id="edit_printer_model"
                                   class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Serial Number</label>
                            <input type="text" name="serial_number" id="edit_printer_serial"
                                   class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Status *</label>
                            <select name="status" id="edit_printer_status"
                                    class="form-select" required>
                                <option value="Working">Working</option>
                                <option value="For Maintenance">For Maintenance</option>
                                <option value="For Checking">For Checking</option>
                                <option value="Retired">Retired</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Remarks</label>
                            <textarea name="remarks" id="edit_printer_remarks"
                                      class="form-control" rows="3"></textarea>
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Cancel
                    </button>
                    <button type="submit" class="btn btn-primary">Update Printer</button>
                </div>

            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    document.querySelectorAll('.edit-printer').forEach(button => {
        button.addEventListener('click', function () {
            const id = this.dataset.id;

            document.getElementById('editPrinterForm').action =
                "{{ url('/printers') }}/" + id;

            document.getElementById('edit_printer_name').value = this.dataset.name || '';
            document.getElementById('edit_printer_office').value = this.dataset.office || '';
            document.getElementById('edit_printer_brand').value = this.dataset.brand || '';
            document.getElementById('edit_printer_model').value = this.dataset.model || '';
            document.getElementById('edit_printer_serial').value = this.dataset.serial || '';
            document.getElementById('edit_printer_status').value = this.dataset.status || 'Working';
            document.getElementById('edit_printer_remarks').value = this.dataset.remarks || '';
        });
    });
</script>

</body>
</html>
