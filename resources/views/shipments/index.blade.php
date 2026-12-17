@extends('layout')

@section('content')
<h1>Shipments</h1>
<div style="overflow-x:auto">
<table>
    <thead>
        <tr><th>Title</th><th>Status</th><th>Price</th><th>User ID</th><th>Documents</th></tr>
    </thead>
    <tbody>
    @forelse ($shipments as $shipment)
        <tr>
            <td><a href="{{ route('shipments.show', $shipment) }}">{{ $shipment->title }}</a></td>
            <td>{{ $shipment->status }}</td>
            <td>${{ number_format($shipment->price, 2) }}</td>
            <td>{{ $shipment->user_id ?? 'NULL' }}</td>
            <td>{{ $shipment->documents->count() }}</td>
        </tr>
    @empty
        <tr><td colspan="5">No shipments yet.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
@endsection
