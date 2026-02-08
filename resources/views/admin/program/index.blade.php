@extends('admin.dashboard')

@section('content')
<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 20px;">
        <h2 style="margin:0;">Data Program Donasi</h2>
        <a href="{{ route('admin.program.create') }}" 
           style="background:#4f46e5; color:white; padding:10px 20px; border-radius:8px; text-decoration:none; font-weight:bold;">
           + Tambah Program
        </a>
    </div>

    @if(session('success'))
        <div style="background:#dcfce7; color:#166534; padding:12px; border-radius:8px; margin-bottom:20px;">
            {{ session('success') }}
        </div>
    @endif

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Judul Program</th>
                <th>Target</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($programs as $program)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td><b>{{ $program->title }}</b></td>
                <td>Rp {{ number_format($program->target_amount, 0, ',', '.') }}</td>
                <td>
                    <span style="padding:4px 8px; border-radius:6px; font-size:12px; background: {{ $program->is_active ? '#dcfce7' : '#fee2e2' }}; color: {{ $program->is_active ? '#166534' : '#991b1b' }};">
                        {{ $program->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('admin.program.edit', $program->id) }}" style="color:#4f46e5; text-decoration:none;">Edit</a> |
                    <form action="{{ route('admin.program.destroy', $program->id) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button type="submit" onclick="return confirm('Hapus program ini?')" style="background:none; border:none; color:#ef4444; cursor:pointer; padding:0;">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align:center; padding:30px;">Belum ada data program.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 20px;">
        {{ $programs->links() }}
    </div>
</div>
@endsection