<span hidden data-range="{{ $start->startOfMonth()->format('j M') }} – {{ $end->endOfMonth()->format('j M Y') }}"></span>
@forelse($reports as $report)
    @php($person=$report['person'])
    <article class="card day-card">
        <header>
            <div class="day-person">
                <span aria-hidden="true">{{ Str::upper(Str::substr($person->name,0,1)) }}</span>
                <div><strong>{{ $person->name }}</strong><small>ID {{ $report['code'] }} · {{ $person->branchName ?? 'Main Branch' }}</small></div>
            </div>
            <div>{{ $report['designation'] }}<small>{{ $person->roleName ?? $person->departmentType }}</small></div>
            <div class="day-hours"><small>Working hours</small><strong>{{ $report['total'] }}</strong></div>
            <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="collapse" data-bs-target="#summary{{ $person->id }}" aria-expanded="false">
                <i class="ti ti-chart-bar"></i> Summary
            </button>
        </header>
        <div class="collapse" id="summary{{ $person->id }}">
            <div class="day-summary">
                <strong>Day breakdown</strong>
                @foreach($report['counts'] as $status=>$count)<span>{{ $status }} · {{ $count }}</span>@endforeach
            </div>
        </div>
        <div class="day-scroll" tabindex="0">
            <table aria-label="{{ $person->name }} attendance">
                <thead><tr><th>Date</th>
                    @foreach($calendar as $date=>$caption)<th scope="col">{{ $caption }}</th>@endforeach
                </tr></thead>
                <tbody>
                    @foreach($labels as $i=>$label)
                        <tr><th scope="row">{{ $label }}</th>
                            @foreach($calendar as $date=>$caption)
                                <td>
                                    @if(isset($report['days'][$date]))
                                        @include('employee.hr.day_value',['day'=>$report['days'][$date]])
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </article>
@empty
    <div class="day-empty"><i class="ti ti-user-search" aria-hidden="true"></i>{{ empty($filters['employee']) ? 'Select an employee to view the monthly report.' : 'No records match the selected filters.' }}</div>
@endforelse
