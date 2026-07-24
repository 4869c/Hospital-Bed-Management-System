{{--
    components/table.blade.php
    Reusable data-table wrapper.

    Props:
      - $headers (array)  list of column header strings
      - $empty   (string) message to display when there is no data
    Default slot:     the raw <tr>...</tr> rows
--}}
@props(['headers' => [], 'empty' => 'No records found.'])

@php
    $rendered = trim((string) $slot);
    $hasRows = $rendered !== '';
@endphp

<div class="table-responsive">
    <table class="table hb-table align-middle">
        <thead>
            <tr>
                @foreach ($headers as $header)
                    <th>{{ $header }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @if ($hasRows)
                {{ $slot }}
            @else
                <tr>
                    <td colspan="{{ count($headers) ?: 1 }}" class="text-center text-muted py-5">
                        <i class="bi bi-inbox d-block mb-2" style="font-size:1.6rem"></i>
                        {{ $empty }}
                    </td>
                </tr>
            @endif
        </tbody>
    </table>
</div>
