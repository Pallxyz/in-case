@props(['name'])

@switch($name)
    @case('squares-2x2')
        <x-icon.squares-2x2 {{ $attributes }} />
        @break
    @case('cube')
        <x-icon.cube {{ $attributes }} />
        @break
    @case('calendar-days')
        <x-icon.calendar-days {{ $attributes }} />
        @break
    @case('calendar')
        <x-icon.calendar {{ $attributes }} />
        @break
    @case('clock')
        <x-icon.clock {{ $attributes }} />
        @break
    @case('academic-cap')
        <x-icon.academic-cap {{ $attributes }} />
        @break
    @case('identification')
        <x-icon.identification {{ $attributes }} />
        @break
    @case('bell')
        <x-icon.bell {{ $attributes }} />
        @break
    @case('map-pinned')
        <x-icon.map-pinned {{ $attributes }} />
        @break
    @case('backpack')
        <x-icon.backpack {{ $attributes }} />
        @break
    @case('scan-line')
        <x-icon.scan-line {{ $attributes }} />
        @break
    @case('user-round')
        <x-icon.user-round {{ $attributes }} />
        @break
    @case('calendar-check')
        <x-icon.calendar-check {{ $attributes }} />
        @break
    @case('package')
        <x-icon.package {{ $attributes }} />
        @break
    @case('upc-scan')
        <x-icon.upc-scan {{ $attributes }} />
        @break
    @case('circle-user-round')
        <x-icon.circle-user-round {{ $attributes }} />
        @break
@endswitch