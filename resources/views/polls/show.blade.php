@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4>{{ $poll->title }}</h4>
            <a href="{{ route('polls.index') }}" class="btn btn-sm btn-secondary">Kembali</a>
        </div>
        <div class="card-body">
            @if($poll->description)
                <p class="text-muted">{{ $poll->description }}</p>
            @endif
            <p>
                <strong>Status:</strong> 
                <span class="badge bg-{{ $poll->status == 'active' ? 'success' : 'secondary' }}">
                    {{ ucfirst($poll->status) }}
                </span>
            </p>

            <hr>
            <h5>Pertanyaan ({{ $poll->questions->count() }})</h5>

            @if($poll->status === 'active')
                <form>
                    @foreach($poll->questions as $qIndex => $question)
                    <div class="border p-3 mb-4 rounded" style="background:#f9f9f9;">
                        <p class="mb-3"><strong>{{ $qIndex + 1 }}. {{ $question->text }}</strong></p>
                        
                        <div class="ps-4">
                            @foreach($question->answers as $aIndex => $answer)
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" 
                                       name="question_{{ $question->id }}" 
                                       id="answer_{{ $answer->id }}" 
                                       value="{{ $answer->id }}"
                                       {{ old('question_'.$question->id) == $answer->id ? 'checked' : '' }}>
                                <label class="form-check-label" for="answer_{{ $answer->id }}">
                                    {{ $answer->text }}
                                </label>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endforeach

                    <div class="text-center mt-4">
                        <button type="button" class="btn btn-primary btn-lg" 
                                onclick="alert('Fitur submit belum diimplementasikan sesuai soal. Hanya tampilan polling.')">
                            Submit Jawaban
                        </button>
                    </div>
                </form>
            @else
                @foreach($poll->questions as $qIndex => $question)
                <div class="border p-3 mb-3 rounded bg-light">
                    <p><strong>{{ $qIndex + 1 }}. {{ $question->text }}</strong></p>
                    <ol class="ps-4">
                        @foreach($question->answers as $answer)
                            <li>{{ $answer->text }}</li>
                        @endforeach
                    </ol>
                </div>
                @endforeach

                <div class="alert alert-info text-center">
                    Polling ini <strong>tidak aktif</strong> dan tidak dapat diisi.
                </div>
            @endif
        </div>

        <div class="card-footer text-end">
            <a href="{{ route('polls.edit', $poll) }}" class="btn btn-sm btn-warning">Edit</a>
        </div>
    </div>
</div>
@endsection