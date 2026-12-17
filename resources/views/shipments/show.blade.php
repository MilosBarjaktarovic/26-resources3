@extends('layout')

@section('content')
<h1>{{ $shipment->title }}</h1>
<dl>
    <dt>Shipment ID</dt><dd>{{ $shipment->id }}</dd>
    <dt>From</dt><dd>{{ $shipment->from_city }}, {{ $shipment->from_country }}</dd>
    <dt>To</dt><dd>{{ $shipment->to_city }}, {{ $shipment->to_country }}</dd>
    <dt>Price</dt><dd>${{ number_format($shipment->price, 2) }}</dd>
    <dt>Status</dt><dd>{{ $shipment->status }}</dd>
    <dt>User ID</dt><dd>{{ $shipment->user_id ?? 'NULL' }}</dd>
    <dt>Details</dt><dd>{{ $shipment->details ?? '—' }}</dd>
    <dt>Created</dt><dd>{{ $shipment->created_at }}</dd>
    <dt>Updated</dt><dd>{{ $shipment->updated_at }}</dd>
</dl>
<h2>Documents</h2>
@forelse ($shipment->documents as $document)
    <p>
    @if (in_array(pathinfo($document->document_name, PATHINFO_EXTENSION), ['jpg', 'jpeg', 'png', 'webp']))
        <img src="{{ asset('storage/documents/' . $shipment->id . '/' . $document->document_name) }}" alt="Shipment image {{ $loop->iteration }}">
    @else
        <a href="{{ asset('storage/documents/' . $shipment->id . '/' . $document->document_name) }}">{{ $document->document_name }}</a>
    @endif
    </p>
@empty
    <p>No documents uploaded.</p>
@endforelse
@endsection
