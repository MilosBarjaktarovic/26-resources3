@extends('layout')

@section('content')
<h1>Create New Shipment</h1>
@if ($errors->any())
    <ul role="alert">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif
<form method="POST" action="{{ route('shipments.store') }}" enctype="multipart/form-data">
    @csrf
    @foreach (['title' => 'Title', 'from_city' => 'From City', 'from_country' => 'From Country', 'to_city' => 'To City', 'to_country' => 'To Country'] as $field => $label)
        <label>{{ $label }}
            <input type="text" name="{{ $field }}" value="{{ old($field) }}" maxlength="255" required>
        </label>
    @endforeach
    <label>Price ($)
        <input type="number" name="price" min="0" max="99999999.99" step="0.01" value="{{ old('price') }}" required>
    </label>
    <label>Status
        <select name="status" required>
            @foreach (\App\Models\Shipment::ALLOWED_STATUSES as $status)
                <option value="{{ $status }}" @selected(old('status', 'unassigned') === $status)>{{ ucfirst($status) }}</option>
            @endforeach
        </select>
    </label>
    <label>Documents (up to 4 MB each)
        <input type="file" name="documents[]" multiple accept=".jpg,.jpeg,.png,.webp,.pdf,.doc,.docx">
    </label>
    <label>Details
        <textarea name="details" rows="4">{{ old('details') }}</textarea>
    </label>
    <button type="submit">Create Shipment</button>
</form>
@endsection
