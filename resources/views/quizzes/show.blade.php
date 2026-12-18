@extends('layouts.site')

@section('title', 'Physics foundations quiz')

@section('content')
    <section class="quiz-page section-wrap" data-quiz data-duration="600">
        <div class="quiz-top">
            <div><div class="eyebrow"><span class="eyebrow-line"></span>PHYSICS FOUNDATIONS</div><h1>Take a moment. Think it through.</h1></div>
            <div class="quiz-timer" aria-live="polite"><span>TIME LEFT</span><strong data-timer>10:00</strong></div>
        </div>
        <form action="{{ route('quizzes.submit') }}" method="POST" data-quiz-form>
            @csrf
            @foreach ($questions as $question)
                <fieldset class="question-card">
                    <legend><span class="question-number">QUESTION {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><span class="question-text">{{ $question['question'] }}</span></legend>
                    <div class="answer-options">
                        @foreach ($question['choices'] as $choice)
                            <label class="answer-option"><input type="radio" name="answers[{{ $loop->parent->index }}]" value="{{ $loop->index }}"><span class="answer-letter">{{ chr(65 + $loop->index) }}</span><span>{{ $choice }}</span></label>
                        @endforeach
                    </div>
                </fieldset>
            @endforeach
            <div class="quiz-submit"><p>Your score and answer explanations will be saved to your student space.</p><button class="button button-orange" type="submit">Finish quiz <span aria-hidden="true">↗</span></button></div>
        </form>
    </section>
@endsection
