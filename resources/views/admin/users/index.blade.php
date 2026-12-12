@extends('layout.admin')

@section('title', 'Kelola Pengguna')
@section('subtitle', 'Daftar seluruh akun pengguna dan administrator sistem')

@section('content')
  @include('admin._alert')

  <div class="table-card-custom">
    <div class="table-responsive">
      <table class="table-custom">
        <thead>
          <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Role</th>
            <th class="text-center">Aksi</th>
          </tr>
        </thead>
        <tbody>

          @forelse ($users as $item)
            <tr>
              <td>{{ $loop->iteration }}</td>
              <td class="table-product-name">{{ $item->name }}</td>
              <td>{{ $item->email }}</td>
              <td>
                @if ($item->role === 'admin')
                  <span class="badge-table success">Admin</span>
                @else
                  <span class="badge-table failed">User</span>
                @endif
              </td>
              <td>
                <div class="d-flex justify-content-center gap-2">

                  @if (Auth::id() !== $item->id)
                    <form action="{{ route('admin.users.destroy', $item) }}" method="POST"
                          onsubmit="return confirm('Hapus pengguna ini?')">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn-custom btn-custom-danger btn-custom-sm">
                        <i class="bi bi-trash"></i> Hapus
                      </button>
                    </form>
                  @else
                    <span class="text-muted">Akun Aktif</span>
                  @endif

                </div>
              </td>
            </tr>

          @empty
          
            <tr>
              <td colspan="5" class="text-center">Belum ada data pengguna.</td>
            </tr>
            
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection