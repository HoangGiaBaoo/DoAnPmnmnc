@foreach ($categories as $root)
    <option value="{{ $root->id }}" class="fw-bold" @selected((int) $selected === $root->id)>{{ $root->name }}</option>
    @foreach ($root->children as $child)
        <option value="{{ $child->id }}" @selected((int) $selected === $child->id)>&nbsp;&nbsp;&nbsp;{{ $child->name }}</option>
    @endforeach
@endforeach
