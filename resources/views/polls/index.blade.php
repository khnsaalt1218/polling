@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-3">
        <div class="col">
            <h2>Daftar Polling</h2>
        </div>
        <div class="col text-end">
            <a href="{{ route('polls.create') }}" class="btn btn-primary">Buat Polling Baru</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            @if($polls->count() == 0)
                <p class="text-muted">Belum ada polling.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Judul</th>
                                <th>Status</th>
                                <th>Jumlah Pertanyaan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($polls as $index => $poll)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $poll->title }}</td>
                                <td>
                                    <span class="badge bg-{{ $poll->status == 'active' ? 'success' : 'secondary' }}">
                                        {{ ucfirst($poll->status) }}
                                    </span>
                                </td>
                                <td>{{ $poll->questions->count() }}</td>
                                <td>
                                    <a href="{{ route('polls.show', $poll) }}" class="btn btn-sm btn-info">Lihat</a>
                                    <a href="{{ route('polls.edit', $poll) }}" class="btn btn-sm btn-warning">Edit</a>
                                    <form action="{{ route('polls.destroy', $poll) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" 
                                                onclick="return confirm('Yakin hapus polling ini?')">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection