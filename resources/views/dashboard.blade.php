<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Dashboard</title>
</head>

<body>
    <h1>Hospital Dashboard</h1>
    <h2>Occupancy Rate</h2>
    <ul>
        @foreach ($occupancy as $ward)
            <li>
                {{ $ward['service'] }}: {{ number_format($ward['rate'], 2) }}%
                ({{ $ward['occupied_beds'] }}/{{ $ward['total_beds'] }} beds)
            </li>
        @endforeach
    </ul>

    <h2>Average Length of Stay</h2>
    <p>Global: {{ number_format($globalAverageLos, 1) }} days</p>
    <ul>
        @foreach ($occupancy as $ward)
            <li>
                {{ $ward['service'] }}:{{ number_format($serviceAverageLos->get($ward['service_id'], 0), 1) }} days
            </li>
        @endforeach
    </ul>

    <h2>Patient Volume Trends</h2>
    <h3>Daily Admissions</h3>
    <ul>
        @foreach ($dailyAdmissions as $date => $count)
            <li>{{ $date }}: {{ $count }}</li>
            @endforeach
    </ul>

    <h3>Weekly Admissions</h3>
    <ul>
        @foreach ($weeklyAdmissions as $date => $count)
            <li>
                {{ $date }}: {{ $count }}
            </li>@endforeach</ul>
    <h2>Estimated Bed Availability</h2>
    <ul>
        @foreach ($bedAvailability as $bed)
            <li>
                Bed {{ $bed['bed_id'] }} ({{ $bed['service'] }}):{{ $bed['available_on'] }}
            </li>
        @endforeach
    </ul>
</body>

</html>