<form action="{{ route('admin.orders.assign', $order) }}" method="POST">
    @csrf
    <select name="liveur_id" class="form-select">
        @foreach($availableLiveurs as $liveur)
            <option value="{{ $liveur->id }}">
                {{ $liveur->name }} ({{ $liveur->vehicle_type }})
            </option>
        @endforeach
    </select>
    <button type="submit" class="btn btn-primary">Attribuer</button>
</form>
