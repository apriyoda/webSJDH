@extends('admin.dashboard')

@section('content')
<div class="card">
    <h2>Edit Program</h2>

    <form action="{{ route('admin.program.update', $program->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Judul Program</label>
        <input type="text" name="title" value="{{ $program->title }}" required class="input">

        <label>Slug</label>
        <input type="text" name="slug" value="{{ $program->slug }}" required class="input">

        <label>Deskripsi</label>
        <textarea name="description" rows="4" class="input">{{ $program->description }}</textarea>

        <label>Target Donasi</label>
        <input type="number" name="target_amount"
               value="{{ $program->target_amount }}" required class="input">

        <label>
            <input type="checkbox" name="is_active" value="1"
                   {{ $program->is_active ? 'checked' : '' }}>
            Aktifkan Program
        </label>

        <br><br>

        <button type="submit"
                style="background:#16a34a;color:white;padding:10px 16px;border:none;border-radius:8px;">
            Update
        </button>

        <a href="{{ route('admin.program.index') }}" style="margin-left:10px;">
            Batal
        </a>
    </form>
</div>

<style>
.input {
    width: 100%;
    padding: 10px;
    margin-bottom: 14px;
    border-radius: 8px;
    border: 1px solid #d1d5db;
}
</style>
@endsection
