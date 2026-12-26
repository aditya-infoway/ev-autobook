{{-- Gate pass details page: Customer Voice check points + images --}}
<div class="table-responsive">
    <table class="table table-bordered align-middle">
        <thead class="thead-light">
            <tr>
                <th style="width:30%">Customer Voice</th>
                <th>Check Point Type / Images</th>
            </tr>
        </thead>
        <tbody>
            @forelse($voices->where('delete', 0) as $voice)
                <tr>
                    <td>{{ $voice->voiceText }}</td>
                    <td>
                        @forelse($voiceCheckpoints->get($voice->customervoiceId, collect()) as $cp)
                            <div class="mb-2">
                                <div class="fw-semibold">{{ $cp->checkPointType }}</div>
                                @foreach($cp->images ?? [] as $img)
                                    <a href="{{ asset($img) }}" target="_blank">
                                        <img src="{{ asset($img) }}" alt="" class="rounded border me-1 mt-1"
                                             style="width:70px;height:70px;object-fit:cover;">
                                    </a>
                                @endforeach
                            </div>
                        @empty
                            -
                        @endforelse
                    </td>
                </tr>
            @empty
                <tr><td colspan="2" class="text-center">No customer voice</td></tr>
            @endforelse
        </tbody>
    </table>
</div>