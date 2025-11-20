@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Buat Polling Baru</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('polls.store') }}" method="POST">
        @csrf
        <div class="card">
            <div class="card-body">
                <div class="mb-3">
                    <label>Judul Polling <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
                </div>

                <div class="mb-3">
                    <label>Deskripsi</label>
                    <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
                </div>

                <div class="mb-3">
                    <label>Status <span class="text-danger">*</span></label>
                    <select name="status" class="form-control" required>
                        <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>

                <hr>
                <h5>Pertanyaan</h5>
                <div id="questions-container">
                    <!-- Pertanyaan akan ditambahkan via JS -->
                </div>

                <button type="button" class="btn btn-sm btn-secondary mb-3" onclick="addQuestion()">+ Tambah Pertanyaan</button>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-success">Simpan Polling</button>
                <a href="{{ route('polls.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </div>
    </form>
</div>

<script>
let questionIndex = 0;

function addQuestion() {
    const container = document.getElementById('questions-container');
    const qIndex = questionIndex++;

    const questionHtml = `
        <div class="border p-3 mb-3 rounded" style="background:#f9f9f9;">
            <div class="mb-2">
                <label>Pertanyaan #${qIndex + 1} <span class="text-danger">*</span></label>
                <input type="text" name="questions[${qIndex}][text]" class="form-control" required>
            </div>

            <div class="answers-container" data-index="${qIndex}">
                <label>Jawaban (min 2) <span class="text-danger">*</span></label>
                <div class="answer-item mb-2">
                    <input type="text" name="questions[${qIndex}][answers][0][text]" class="form-control" placeholder="Jawaban 1" required>
                </div>
                <div class="answer-item mb-2">
                    <input type="text" name="questions[${qIndex}][answers][1][text]" class="form-control" placeholder="Jawaban 2" required>
                </div>
            </div>
            <button type="button" class="btn btn-sm btn-outline-primary" onclick="addAnswer(${qIndex})">+ Jawaban</button>
            ${questionIndex > 1 ? `<button type="button" class="btn btn-sm btn-outline-danger float-end" onclick="this.closest('.border').remove()">Hapus Pertanyaan</button>` : ''}
        </div>
    `;

    container.insertAdjacentHTML('beforeend', questionHtml);
}

function addAnswer(qIndex) {
    const container = document.querySelector(`.answers-container[data-index="${qIndex}"]`);
    const answerCount = container.querySelectorAll('.answer-item').length;
    const input = document.createElement('div');
    input.className = 'answer-item mb-2';
    input.innerHTML = `<input type="text" name="questions[${qIndex}][answers][${answerCount}][text]" class="form-control" placeholder="Jawaban ${answerCount + 1}" required>`;
    container.appendChild(input);
}

// Tambahkan 1 pertanyaan saat halaman dibuka
window.onload = () => addQuestion();
</script>
@endsection