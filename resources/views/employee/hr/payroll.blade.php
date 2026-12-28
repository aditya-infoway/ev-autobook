@extends('employee.layouts.app')

@section('title', 'Monthly Payroll')

@section('content')

    <div class="page-wrapper">
        <div class="content">

            <div class="page-header d-flex align-items-center justify-content-between">
                <div>
                    <h4 class="fw-bold">Monthly Payroll</h4>
                    <h6 class="text-muted">View and export monthly employee payroll</h6>
                </div>
            </div>

            <div class="card">
                <div class="card-body">

                    <form action="{{ route('employee.hr.payroll.export') }}" method="GET">

                        <div class="row align-items-end">
                            <div class="col-md-2">
                                <label for="month" class="form-label">Select Month</label>

                                <select name="month" id="month" class="form-select select2" required>
                                    @for ($i = 0; $i < 12; $i++)
                                        @php $m = today()->copy()->subMonths($i); @endphp

                                        <option value="{{ $m->format('Y-m') }}"
                                            {{ request('month', today()->format('Y-m')) == $m->format('Y-m') ? 'selected' : '' }}>
                                            {{ $m->format('M Y') }}
                                        </option>
                                    @endfor
                                </select>
                            </div>

                            <div class="col-md-auto">
                                <button type="submit" class="btn btn-primary">
                                    <i class="ti ti-file-spreadsheet"></i>
                                    Export Excel
                                </button>
                            </div>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

@endsection
