@extends('layouts.admin')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span>Kelola Aturan</span>
                        <a href="{{ route('rules.create') }}" class="btn btn-primary btn-sm">Tambah Aturan</a>
                    </div>

                    <div class="card-body">
                        @if (session('success'))
                            <div class="alert alert-success" role="alert">
                                {{ session('success') }}
                            </div>
                        @endif

                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="table-light text-center">
                                    <tr>
                                        <th>No.</th>
                                        <th>Kondisi Aturan</th>
                                        <th>Nilai Output</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($rules as $index => $rule)
                                        <tr>
                                            <td class="text-center">{{ $index + 1 }}</td>
                                            <td>
                                                IF
                                                @foreach ($rule->conditions as $i => $condition)
                                                    <strong>{{ $condition->symptom->name }}</strong> is
                                                    <span class="badge bg-secondary">{{ strtoupper($condition->membership_type) }}</span>
                                                    @if ($i < count($rule->conditions) - 1)
                                                        AND
                                                    @endif
                                                @endforeach
                                            </td>
                                            <td class="text-center">{{ $rule->output_value }}</td>
                                            <td class="text-center">
                                                <a href="{{ route('rules.edit', $rule->id) }}" class="btn btn-sm btn-info">Edit</a>
                                                <form action="{{ route('rules.destroy', $rule->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger"
                                                        onclick="return confirm('Apakah Anda yakin ingin menghapus aturan ini?')">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted">Belum ada aturan.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
