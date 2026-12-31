    <div class="lb-tools">
        <label class="d-flex align-items-center gap-2">Rows
            <select class="form-select form-select-sm w-auto" id="lb-size" aria-label="Rows per page">
                @foreach([10,25,50,100] as $size)
                    <option value="{{ $size }}" @selected($employees->perPage() == $size)>{{ $size }}</option>
                @endforeach
            </select>
        </label>
        <div class="lb-count">
            <i class="ti ti-users"></i> {{ $employees->total() }} {{ Str::plural('employee', $employees->total()) }}
            <span>{{ $types->count() }} leave {{ Str::plural('type', $types->count()) }}</span>
        </div>
        @if($filtered)
            <a href="{{ route('employee.hr.leave-balance.index', request()->except(['from','to','page'])) }}">Full year <i class="ti ti-calendar-repeat"></i></a>
        @endif
    </div>
    @if($allTypes->isEmpty())
        <div class="lb-empty">No leave types yet. <a href="{{ route('employee.hr.leavetype.index') }}">Open Leave Master</a></div>
    @elseif($types->isEmpty() || $employees->isEmpty())
        <div class="lb-empty">No matches for these filters. <a href="{{ route('employee.hr.leave-balance.index') }}">View all</a></div>
    @else
        <div class="lb-key">
            <span><b>Available / Total</b> · Financial year</span>
            <span>Used = approved days in selected dates</span>
            <span>Annual balance includes pending deductions</span>
            <span><b>∞</b> Unlimited</span><span>— Not applicable</span>
        </div>
        <div class="lb-scroll" tabindex="0" role="region" aria-label="Leave days by employee and type">
            <table aria-label="Leave balances in days">
                <thead>
                    <tr>
                        <th rowspan="2" scope="col" class="lb-name">Employee name</th>
                        <th rowspan="2" scope="col" class="lb-role">Role</th>
                        @foreach($types as $type)
                            <th colspan="2" scope="colgroup">{{ $type->leaveName }} @if(!$type->status)<small>(Inactive)</small>@endif</th>
                        @endforeach
                    </tr>
                    <tr>
                        @foreach($types as $type)
                            <th scope="col">Available / Total</th><th scope="col">Used</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($employees as $person)
                        <tr>
                            <th scope="row" class="lb-name"><div><span aria-hidden="true">{{ mb_strtoupper(mb_substr($person->name, 0, 1)) }}</span>{{ $person->name }}</div>
                                <small class="lb-location">{{ $person->branchName ?: 'Head office / Unassigned' }}</small></th>
                            <td class="lb-role">{{ $person->roleName ?: 'Unassigned' }}</td>
                            @foreach($types as $type)
                                @php($b = $person->balances[$type->id])
                                <td class="lb-available">
                                    <span class="lb-mobile">{{ $type->leaveName }} @if(!$type->status)(Inactive)@endif</span>
                                    <div>
                                        <small class="lb-mobile">Available / Total</small>
                                        @if(!$b['eligible'])
                                            —
                                        @elseif($b['entitled'] === null)
                                            <strong class="lb-infinity" aria-label="Unlimited">∞</strong>
                                        @else
                                            <strong class="{{ $b['available'] <= 0 ? 'lb-low' : '' }}">{{ $b['available'] }}</strong> / {{ $b['entitled'] }}
                                        @endif
                                        @if($b['pending'] > 0)<small class="lb-held">{{ $b['pending'] }} pending</small>@endif
                                    </div>
                                </td>
                                <td class="lb-used"><small class="lb-mobile">Used</small><span>{{ $b['used'] }}</span></td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($employees->hasPages())
            <div class="lb-pages">{{ $employees->onEachSide(1)->links('pagination::bootstrap-5') }}</div>
        @endif
    @endif
