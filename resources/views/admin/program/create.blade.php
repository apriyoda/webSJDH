@extends('admin.dashboard')

@section('content')
<div class="card">
    <h2 style="margin-top:0;">Tambah Program Baru</h2>

    @if ($errors->any())
        <div style="background:#fee2e2; color:#991b1b; padding:12px; border-radius:8px; margin-bottom:20px;">
            <ul style="margin:0;">
                @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.program.store') }}" method="POST">
        @csrf
        <label>Judul Program</label>
        <input type="text" name="title" value="{{ old('title') }}" required class="input" placeholder="Masukkan judul donasi">

        <label>Deskripsi</label>
        <textarea name="description" rows="5" required class="input" placeholder="Jelaskan detail program...">{{ old('description') }}</textarea>

        <label>Target Donasi (Rp)</label>
        <input type="number" name="target_amount" value="{{ old('target_amount') }}" required class="input" placeholder="Contoh: 50000000">

        <label style="display: flex; align-items: center; margin-bottom: 20px; cursor: pointer;">
            <input type="checkbox" name="is_active" value="1" checked>
            <span style="margin-left: 10px;">Aktifkan Program</span>
        </label>

        <button type="submit" style="background:#4f46e5; color:white; padding:12px 24px; border:none; border-radius:8px; font-weight:bold; cursor:pointer;">
            Simpan Program
        </button>
        <a href="{{ route('admin.program.index') }}" style="margin-left:15px; color:#6b7280; text-decoration:none;">Batal</a>
    </form>
</div>
@endsection