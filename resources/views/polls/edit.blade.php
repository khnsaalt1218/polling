{{-- resources/views/polls/edit.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Edit Polling</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('polls.update', $poll) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card">
            <div class="card-body">

                <!-- Judul & Deskripsi -->
                <div class="mb-3">
                    <label class="form-label">Judul Polling <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control"
                           value="{{ old('title', $poll->title) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description" class="form-control" rows="3">{{ old('description', $poll->description) }}</textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label">Status <span class="text-danger">*</span></label>
                    <select name="status" class="form-select" required>
                        <option value="active" {{ old('status', $poll->status) === 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="inactive" {{ old('status', $poll->status) === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>

                <hr>
                <h5 class="mb-3">Pertanyaan</h5>

                <div id="questions-container">
                    @foreach($poll->questions as $qIndex => $question)
                        <div class="border p-4 mb-4 rounded shadow-sm bg-light position-relative"
                             data-question-id="{{ $question->id }}">

                            <!-- Hidden ID pertanyaan lama -->
                            <input type="hidden" name="questions[{{ $qIndex }}][id]" value="{{ $question->id }}">

                            <div class="mb-3">
                                <label class="form-label">Pertanyaan #{{ $qIndex + 1 }} <span class="text-danger">*</span></label>
                                <input type="text" name="questions[{{ $qIndex }}][text]" class="form-control"
                                       value="{{ old("questions.{$qIndex}.text", $question->text) }}" required>
                            </div>

                            <div class="answers-container" data-index="{{ $qIndex }}">
                                @foreach($question->answers as $aIndex => $answer)
                                    <div class="answer-item mb-2 d-flex gap-2">
                                        <!-- Hidden ID jawaban lama (penting!) -->
                                        <input type="hidden" name="questions[{{ $qIndex }}][answers][{{ $aIndex }}][id]"
                                               value="{{ $answer->id }}">

                                        <input type="text"
                                               name="questions[{{ $qIndex }}][answers][{{ $aIndex }}][text]"
                                               class="form-control"
                                               value="{{ old("questions.{$qIndex}.answers.{$aIndex}.text", $answer->text) }}"
                                               placeholder="Jawaban {{ $aIndex + 1 }}" required>

                                        <button type="button" class="btn btn-sm btn-outline-danger"
                                                onclick="this.closest('.answer-item').remove()">×</button>
                                    </div>
                                @endforeach
                            </div>

                            <button type="button" class="btn btn-sm btn-outline-primary mt-2"
                                    onclick="addAnswer({{ $qIndex }})">
                                + Tambah Jawaban
                            </button>

                            <button type="button"
                                    class="btn btn-sm btn-outline-danger position-absolute top-0 end-0 m-2"
                                    onclick="this.closest('[data-question-id]').remove()">
                                Hapus Pertanyaan
                            </button>
                        </div>
                    @endforeach
                </div>

                <button type="button" class="btn btn-secondary mb-4" onclick="addQuestion()">
                    + Tambah Pertanyaan Baru
                </button>
            </div>

            <div class="card-footer d-flex justify-content-end gap-2">
                <button type="submit" class="btn btn-success">Update Polling</button>
                <a href="{{ route('polls.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </div>
    </form>
</div>

<script>
// Index untuk pertanyaan yang sudah ada di database
let questionIndex = {{ $poll->questions->count() }};

function addQuestion() {
    const container = document.getElementById('questions-container');
    const qIndex = questionIndex++;

    const html = `
        <div class="border p-4 mb-4 rounded shadow-sm bg-light position-relative">

            <div class="mb-3">
                <label class="form-label">Pertanyaan #${qIndex + 1} <span class="text-danger">*</span></label>
                <input type="text" name="questions[${qIndex}][text]" class="form-control"
                       placeholder="Tulis pertanyaan di sini" required>
            </div>

            <div class="answers-container" data-index="${qIndex}">
                <div class="answer-item mb-2 d-flex gap-2">
                    <input type="text" name="questions[${qIndex}][answers][0][text]" class="form-control"
                           placeholder="Jawaban 1" required>
                    <button type="button" class="btn btn-sm btn-outline-danger"
                            onclick="this.closest('.answer-item').remove()">×</button>
                </div>
                <div class="answer-item mb-2 d-flex gap-2">
                    <input type="text" name="questions[${qIndex}][answers][1][text]" class="form-control"
                           placeholder="Jawaban 2" required>
                    <button type="button" class="btn btn-sm btn-outline-danger"
                            onclick="this.closest('.answer-item').remove()">×</button>
                </div>
            </div>

            <button type="button" class="btn btn-sm btn-outline-primary mt-2"
                    onclick="addAnswer(${qIndex})">
                + Tambah Jawaban
            </button>

            <button type="button"
                    class="btn btn-sm btn-outline-danger position-absolute top-0 end-0 m-2"
                    onclick="this.closest('.border').remove()">
                Hapus Pertanyaan
            </button>
        </div>
    `;

    container.insertAdjacentHTML('beforeend', html);
}

function addAnswer(qIndex) {
    const container = document.querySelector(`.answers-container[data-index="${qIndex}"]`);
    const answerCount = container.querySelectorAll('.answer-item').length;

    const newAnswer = document.createElement('div');
    newAnswer.className = 'answer-item mb-2 d-flex gap-2';
    newAnswer.innerHTML = `
        <input type="text"
               name="questions[${qIndex}][answers][${answerCount}][text]"
               class="form-control"
               placeholder="Jawaban ${answerCount + 1}" required>
        <button type="button" class="btn btn-sm btn-outline-danger"
                onclick="this.closest('.answer-item').remove()">×</button>
    `;
    container.appendChild(newAnswer);
}
</script>
@endsection