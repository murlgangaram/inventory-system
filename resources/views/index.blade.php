
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Inventory System</title>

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
            color: var(--navy);
            font-family: Arial, sans-serif;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: var(--navy);
            position: fixed;
            top: 0;
            left: 0;
            padding: 25px 16px;
        }

        .sidebar h5 {
            color: white;
            font-weight: 700;
            margin: 0 12px 30px;
        }

        .sidebar a {
            display: block;
            color: #cbd5e1;
            text-decoration: none;
            padding: 12px 14px;
            margin-bottom: 6px;
            border-radius: 8px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: var(--blue);
            color: white;
        }

        .main-content {
            margin-left: 250px;
            padding: 32px;
        }

        .page-title {
            font-weight: 700;
            margin-bottom: 5px;
        }

        .page-description {
            color: var(--muted);
        }

        .stat-card {
            background: white;
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 22px;
            height: 100%;
        }

        .stat-label {
            color: var(--muted);
            font-size: 14px;
            margin-bottom: 12px;
        }

        .stat-number {
            font-size: 30px;
            font-weight: 700;
            margin: 0;
        }

        .stat-icon {
            width: 44px;
            height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: #eff6ff;
            color: var(--blue);
            font-size: 21px;
        }

        .content-card {
            background: white;
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 24px;
        }

        .section-title {
            font-size: 18px;
            font-weight: 700;
        }

        .table thead th {
            background: #f8fafc;
            color: #64748b;
            font-size: 12px;
            white-space: nowrap;
            padding: 14px;
        }

        .table tbody td {
            padding: 14px;
            vertical-align: middle;
        }

        .status-badge {
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-assigned {
            background: #dcfce7;
            color: #166534;
        }

        .status-returned {
            background: #e2e8f0;
            color: #475569;
        }

        .quick-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px;
            border: 1px solid var(--line);
            border-radius: 9px;
            color: var(--navy);
            text-decoration: none;
            margin-bottom: 10px;
        }

        .quick-link:hover {
            border-color: var(--blue);
            color: var(--blue);
            background: #f8fbff;
        }

        .quick-link small {
            color: var(--muted);
        }

        @media (max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
            }

            .main-content {
                margin-left: 0;
                padding: 18px;
            }
        }
    </style>
</head>

<body>

@php
    // Dashboard statistics
    $totalEmployees = \App\Models\Employee::count();

    $totalComputers = \App\Models\Computer::count();

    $totalPrinters = \App\Models\Printer::count();

    $activeAssignments = \App\Models\Assignment::whereNull('returned_at')
        ->count();

    $totalAssignments = \App\Models\Assignment::count();

    // Available equipment
    $availableComputers = \App\Models\Computer::whereDoesntHave(
        'activeAssignments'
    )->count();

    $availablePrinters = \App\Models\Printer::whereDoesntHave(
        'activeAssignments'
    )->count();

    $totalAvailable = $availableComputers + $availablePrinters;

    // Equipment under maintenance
    $computersMaintenance = \App\Models\Computer::where(
        'status',
        'For Maintenance'
    )->count();

    $printersMaintenance = \App\Models\Printer::where(
        'status',
        'For Maintenance'
    )->count();

    $totalMaintenance = $computersMaintenance + $printersMaintenance;


    // Combined analytics across computers, printers and individually tracked assets.
    $computerRows = \App\Models\Computer::all();
    $printerRows = \App\Models\Printer::all();
    $assetRows = \App\Models\EquipmentAsset::all();
    $allEquipment = $computerRows->concat($printerRows)->concat($assetRows);
    $analyticsTotal = $allEquipment->count();
    $analyticsWorking = $allEquipment->where('status', 'Working')->count();
    $analyticsMaintenance = $allEquipment->where('status', 'For Maintenance')->count();
    $analyticsRetired = $allEquipment->where('status', 'Retired')->count();
    $analyticsAssigned = $computerRows->sum(fn ($item) => $item->activeAssignments()->count())
        + $printerRows->sum(fn ($item) => $item->activeAssignments()->count())
        + $assetRows->sum(fn ($item) => $item->activeAssignments()->count());
    $analyticsAvailable = $allEquipment->filter(fn ($item) => $item->status !== 'Retired' && $item->status !== 'For Maintenance')
        ->count() - $analyticsAssigned;
    $analyticsAvailable = max(0, $analyticsAvailable);
    $equipmentByOffice = $allEquipment->groupBy(fn ($item) => $item->office ?: 'Not specified')
        ->map(fn ($items) => $items->count())->sortDesc();
    $retiredByOffice = $allEquipment->where('status', 'Retired')
        ->groupBy(fn ($item) => $item->office ?: 'Not specified')
        ->map(fn ($items) => $items->count())->sortDesc();
@endphp

<aside class="sidebar">
    <h5>Inventory System</h5>

    <a href="{{ route('dashboard') }}" class="active">Dashboard</a>
    <a href="{{ route('employees.index') }}">Employee Record</a>
    <a href="{{ route('computers.index') }}">Equipment Record</a>
</aside>

<main class="main-content">

    <!-- Dashboard Header -->
    <div class="mb-4">
        <h2 class="page-title">Dashboard</h2>
        <p class="page-description">
            Overview of your office equipment inventory and current availability.
        </p>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-3 mb-4">

        <div class="col-md-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="stat-label">Total Employees</p>
                        <h3 class="stat-number">{{ $totalEmployees }}</h3>
                    </div>
                    <div class="stat-icon">👥</div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="stat-label">Total Computers</p>
                        <h3 class="stat-number">{{ $totalComputers }}</h3>
                    </div>
                    <div class="stat-icon">💻</div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="stat-label">Total Printers</p>
                        <h3 class="stat-number">{{ $totalPrinters }}</h3>
                    </div>
                    <div class="stat-icon">🖨️</div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="stat-label">Currently Assigned</p>
                        <h3 class="stat-number">{{ $activeAssignments }}</h3>
                    </div>
                    <div class="stat-icon">📋</div>
                </div>
            </div>
        </div>

    </div>

    <!-- Equipment Overview -->
    <div class="row g-3 mb-4">

        <div class="col-md-6">
            <div class="stat-card">
                <p class="stat-label">Available Equipment</p>
                <h3 class="stat-number">{{ $totalAvailable }}</h3>
                <small class="text-muted">
                    Computers: {{ $availableComputers }}
                    | Printers: {{ $availablePrinters }}
                </small>
            </div>
        </div>

        <div class="col-md-6">
            <div class="stat-card">
                <p class="stat-label">Equipment for Maintenance</p>
                <h3 class="stat-number">{{ $totalMaintenance }}</h3>
                <small class="text-muted">
                    Computers: {{ $computersMaintenance }}
                    | Printers: {{ $printersMaintenance }}
                </small>
            </div>
        </div>

    </div>

    <!-- Equipment Analytics -->
    <section class="content-card mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <div><h5 class="section-title mb-1">Equipment Analytics</h5><small class="text-muted">Live summaries from all registered equipment records.</small></div>
            <a href="{{ route('computers.index') }}" class="btn btn-sm btn-outline-primary">View Equipment Records</a>
        </div>
        <div class="row g-3 mb-4">
            @foreach([
                ['Total Equipment', $analyticsTotal, 'primary'],
                ['Working', $analyticsWorking, 'success'],
                ['Under Maintenance', $analyticsMaintenance, 'warning'],
                ['Retired', $analyticsRetired, 'secondary'],
                ['Assigned', $analyticsAssigned, 'info'],
                ['Available', $analyticsAvailable, 'dark'],
            ] as [$label, $value, $tone])
                <div class="col-6 col-md-4 col-xl-2">
                    <div class="stat-card p-3">
                        <div class="small text-muted mb-2">{{ $label }}</div>
                        <div class="fs-3 fw-bold text-{{ $tone }}">{{ $value }}</div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="row g-4">
            <div class="col-lg-6">
                <h6 class="fw-bold mb-3">Total Equipment by Office</h6>
                @forelse($equipmentByOffice as $officeName => $officeCount)
                    @php $officePercent = $analyticsTotal > 0 ? ($officeCount / $analyticsTotal) * 100 : 0; @endphp
                    <div class="mb-3">
                        <div class="d-flex justify-content-between small mb-1"><span>{{ $officeName }}</span><strong>{{ $officeCount }}</strong></div>
                        <div class="progress" style="height:9px"><div class="progress-bar" role="progressbar" style="width: {{ $officePercent }}%" aria-valuenow="{{ $officePercent }}" aria-valuemin="0" aria-valuemax="100"></div></div>
                    </div>
                @empty
                    <p class="text-muted small">No equipment records available.</p>
                @endforelse
            </div>
            <div class="col-lg-6">
                <h6 class="fw-bold mb-3">Retired Equipment Summary</h6>
                @forelse($retiredByOffice as $officeName => $retiredCount)
                    <div class="d-flex justify-content-between border-bottom py-2 small"><span>{{ $officeName }}</span><strong>{{ $retiredCount }}</strong></div>
                @empty
                    <p class="text-muted small">No retired equipment recorded.</p>
                @endforelse
                <h6 class="fw-bold mt-4 mb-2">Equipment Status</h6>
                <div class="d-flex flex-wrap gap-2">
                    <span class="badge text-bg-success">Working: {{ $analyticsWorking }}</span>
                    <span class="badge text-bg-warning">Maintenance: {{ $analyticsMaintenance }}</span>
                    <span class="badge text-bg-secondary">Retired: {{ $analyticsRetired }}</span>
                </div>
                <h6 class="fw-bold mt-4 mb-2">Assignment Overview</h6>
                <div class="d-flex justify-content-between small border-bottom py-2"><span>Assigned</span><strong>{{ $analyticsAssigned }}</strong></div>
                <div class="d-flex justify-content-between small py-2"><span>Available</span><strong>{{ $analyticsAvailable }}</strong></div>
            </div>
        </div>
    </section>

    <!-- Quick Access -->
    <section class="content-card">
        <h5 class="section-title mb-3">Quick Access</h5>

        <div class="row">
            <div class="col-md-6">
                <a href="{{ route('employees.index') }}" class="quick-link">
                    <div>
                        <strong>Employee Management</strong>
                        <div><small>Manage employee records</small></div>
                    </div>
                    <span>→</span>
                </a>

                <a href="{{ route('computers.index') }}" class="quick-link">
                    <div>
                        <strong>Computer Management</strong>
                        <div><small>Manage computer inventory</small></div>
                    </div>
                    <span>→</span>
                </a>
            </div>

            <div class="col-md-6">
                <a href="{{ route('printers.index') }}" class="quick-link">
                    <div>
                        <strong>Printer Management</strong>
                        <div><small>Manage printer inventory</small></div>
                    </div>
                    <span>→</span>
                </a>
</div>
        </div>
    </section>

    <p class="text-center text-muted small mt-4">
        Inventory System Dashboard
    </p>

</main>

</body>
</html>
