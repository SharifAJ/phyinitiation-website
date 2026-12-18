@extends('layouts.site')

@section('title', $quiz->title)

@section('content')
    <section class="quiz-page section-wrap" data-quiz data-duration="{{ $quiz->duration_minutes * 60 }}">
        <div class="quiz-top">
            <div><div class="eyebrow"><span class="eyebrow-line"></span>{{ $quiz->grade === 'entrance' ? 'JEE · NEET' : 'CLASS '.$quiz->grade }} · {{ $questions->count() }} QUESTIONS</div><h1>{{ $quiz->title }}</h1><p>{{ $quiz->summary }}</p></div>
            <div class="quiz-timer" aria-live="polite"><span>TIME LEFT</span><strong data-timer>{{ sprintf('%02d:00', $quiz->duration_minutes) }}</strong></div>
        </div>
        @if ($errors->any())
            <div class="flash-message" role="alert">Your answers could not be submitted. Please check the form and try again.</div>
        @endif
        <form action="{{ route('quizzes.submit', $quiz) }}" method="POST" data-quiz-form>
            @csrf
            @foreach ($questions as $question)
                <fieldset class="question-card">
                    <legend><span class="question-number">QUESTION {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><span class="question-text">{{ $question['prompt'] }}</span></legend>
                    <div class="answer-options">
                        @foreach ($question['options'] as $choice)
                            <label class="answer-option"><input type="radio" name="answers[{{ $question['id'] }}]" value="{{ $loop->index }}"><span class="answer-letter">{{ chr(65 + $loop->index) }}</span><span>{{ $choice }}</span></label>
                        @endforeach
                    </div>
                </fieldset>
            @endforeach
            <div class="quiz-submit"><p>Your score and answer explanations will be saved to your student space.</p><button class="button button-orange" type="submit">Finish quiz <span aria-hidden="true">↗</span></button></div>
        </form>
    </section>
@endsection
