@extends('layouts.site')

@section('title', ucfirst($section).' management')

@section('content')
    <section class="page-hero section-wrap admin-hero">
        <div class="eyebrow"><span class="eyebrow-line"></span>CONTENT ADMINISTRATION</div>
        <h1>{{ ucfirst($section) }}</h1>
        <p>Add learning content and review or remove existing records. Changes are saved to the academy database.</p>
        <a class="text-link" href="{{ route('admin.dashboard') }}">← Admin dashboard</a>
    </section>
    <section class="section-wrap admin-section">
        @if (in_array($section, ['notes', 'classes', 'quizzes', 'blog', 'gallery'], true))
            <div class="admin-form-panel">
                <div class="section-kicker">ADD NEW</div>
                <h2>{{ $section === 'quizzes' ? 'Create a quiz or add a question' : 'Add '.rtrim($section, 's') }}</h2>
                @if ($section === 'notes')
                    <form class="form-card admin-form" action="{{ route('admin.store', $section) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <label>Title <input name="title" value="{{ old('title') }}" required maxlength="180"></label>
                        <label>Class / level
                            <select name="grade" required><option value="11">Class 11</option><option value="12">Class 12</option><option value="entrance">JEE / NEET</option></select>
                        </label>
                        <label>Short summary <input name="summary" value="{{ old('summary') }}" required maxlength="500"></label>
                        <label>Study content <textarea name="body" rows="12" required maxlength="50000" placeholder="Markdown formatting is supported.">{{ old('body') }}</textarea></label>
                        <label>PDF file (optional) <input type="file" name="pdf" accept="application/pdf"></label>
                        <label class="checkbox-label"><input type="checkbox" name="is_published" value="1" checked> Publish this note</label>
                        <button class="button button-dark" type="submit">Save note</button>
                    </form>
                @elseif ($section === 'classes')
                    <form class="form-card admin-form" action="{{ route('admin.store', $section) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <label>Title <input name="title" value="{{ old('title') }}" required maxlength="180"></label>
                        <div class="form-row">
                            <label>Class / level <select name="grade" required><option value="11">Class 11</option><option value="12">Class 12</option><option value="entrance">JEE / NEET</option></select></label>
                            <label>Topic <input name="topic" value="{{ old('topic') }}" required maxlength="120"></label>
                        </div>
                        <label>Short summary <input name="summary" value="{{ old('summary') }}" required maxlength="500"></label>
                        <label>YouTube video URL <input type="url" name="video_url" value="{{ old('video_url') }}" placeholder="https://www.youtube.com/watch?v=..." required></label>
                        @error('video_url')<p class="field-error">{{ $message }}</p>@enderror
                        <label>Lesson notes <textarea name="lesson_notes" rows="6" maxlength="30000">{{ old('lesson_notes') }}</textarea></label>
                        <label class="checkbox-label"><input type="checkbox" name="members_only" value="1"> Require student login</label>
                        <label class="checkbox-label"><input type="checkbox" name="is_published" value="1" checked> Publish this lesson</label>
                        <button class="button button-dark" type="submit">Save class</button>
                    </form>
                @elseif ($section === 'quizzes')
                    <form class="form-card admin-form" action="{{ route('admin.store', $section) }}" method="POST">
                        @csrf
                        <h3>Create a quiz</h3>
                        <label>Quiz title <input name="title" value="{{ old('title') }}" required maxlength="180"></label>
                        <div class="form-row">
                            <label>Class / level <select name="grade" required><option value="11">Class 11</option><option value="12">Class 12</option><option value="entrance">JEE / NEET</option></select></label>
                            <label>Time limit (minutes) <input type="number" name="duration_minutes" min="1" max="180" value="8" required></label>
                        </div>
                        <label>Short summary <input name="summary" value="{{ old('summary') }}" required maxlength="500"></label>
                        <label class="checkbox-label"><input type="checkbox" name="is_published" value="1" checked> Publish this quiz</label>
                        <button class="button button-dark" type="submit">Create quiz</button>
                    </form>
                    @if ($quizzes->isNotEmpty())
                        <form class="form-card admin-form" action="{{ route('admin.store', $section) }}" method="POST">
                            @csrf
                            <h3>Add a multiple-choice question</h3>
                            <label>Quiz <select name="physics_quiz_id" required>@foreach ($quizzes as $quiz)<option value="{{ $quiz->id }}">{{ $quiz->title }}</option>@endforeach</select></label>
                            <label>Question <textarea name="prompt" rows="3" required maxlength="2000"></textarea></label>
                            @foreach (['a', 'b', 'c', 'd'] as $option)
                                <label>Option {{ strtoupper($option) }} <input name="option_{{ $option }}" required maxlength="500"></label>
                            @endforeach
                            <label>Correct option <select name="correct_option" required><option value="0">A</option><option value="1">B</option><option value="2">C</option><option value="3">D</option></select></label>
                            <label>Explanation <textarea name="explanation" rows="3" required maxlength="2000"></textarea></label>
                            <button class="button button-dark" type="submit">Add question</button>
                        </form>
                    @endif
                @elseif ($section === 'blog')
                    <form class="form-card admin-form" action="{{ route('admin.store', $section) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <label>Title <input name="title" value="{{ old('title') }}" required maxlength="180"></label>
                        <label>Short introduction <textarea name="excerpt" rows="3" required maxlength="500"></textarea></label>
                        <label>Article content <textarea name="body" rows="10" required maxlength="50000"></textarea></label>
                        <label>Cover image (optional) <input type="file" name="cover" accept="image/jpeg,image/png,image/webp"></label>
                        <label class="checkbox-label"><input type="checkbox" name="is_published" value="1" checked> Publish this article</label>
                        <button class="button button-dark" type="submit">Save article</button>
                    </form>
                @elseif ($section === 'gallery')
                    <form class="form-card admin-form" action="{{ route('admin.store', $section) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <label>Caption <input name="caption" value="{{ old('caption') }}" required maxlength="180"></label>
                        <label>Image <input type="file" name="image" accept="image/jpeg,image/png,image/webp" required></label>
                        <label class="checkbox-label"><input type="checkbox" name="is_published" value="1" checked> Publish this illustration</label>
                        <button class="button button-dark" type="submit">Add illustration</button>
                    </form>
                @endif
            </div>
        @endif

        @if ($errors->any())
            <div class="flash-message validation-summary" role="alert">
                <strong>Please correct the following:</strong>
                <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif
        <div class="section-heading-row admin-list-heading">
            <div><div class="section-kicker">CURRENT RECORDS</div><h2>{{ $items->total() }} {{ $section }}</h2></div>
        </div>
        <div class="admin-record-list">
            @forelse ($items as $item)
                <article class="admin-record">
                    <div class="admin-record-copy">
                        @if ($section === 'notes' || $section === 'classes' || $section === 'quizzes' || $section === 'blog')
                            <h3>{{ $item->title }}</h3>
                            <p>{{ $item->summary ?? $item->excerpt ?? $item->topic }}</p>
                        @elseif ($section === 'gallery')
                            <h3>{{ $item->caption }}</h3>
                            @if ($item->image_path)<img class="admin-thumbnail" src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($item->image_path) }}" alt="">@else<span class="resource-hint">Built-in physics diagram</span>@endif
                        @elseif ($section === 'enquiries')
                            <h3>{{ $item->name }} <span class="record-date">{{ $item->created_at->format('M j, Y') }}</span></h3>
                            <p>{{ $item->message }}</p>
                            <div class="admin-contact-details">@if ($item->phone)<a href="tel:{{ $item->phone }}">{{ $item->phone }}</a>@endif @if ($item->email)<a href="mailto:{{ $item->email }}">{{ $item->email }}</a>@endif</div>
                        @elseif ($section === 'students')
                            <h3>{{ $item->name }}</h3>
                            <p>{{ $item->email }} · {{ $item->phone ?: 'No phone number' }} · {{ $item->grade ? strtoupper($item->grade) : 'Level not set' }}</p>
                            <form class="student-password-form" action="{{ route('admin.students.password', $item) }}" method="POST">
                                @csrf
                                <label>New password <input type="password" name="password" required minlength="8" autocomplete="new-password"></label>
                                <label>Confirm password <input type="password" name="password_confirmation" required minlength="8" autocomplete="new-password"></label>
                                <button class="button button-small button-dark" type="submit">Reset password</button>
                            </form>
                        @endif
                        @if ($section === 'quizzes')
                            <span class="resource-hint">{{ $item->questions_count }} questions · {{ $item->duration_minutes }} minutes</span>
                        @endif
                        @if (in_array($section, ['notes', 'classes', 'quizzes', 'blog', 'gallery'], true))
                            <span class="resource-hint">{{ $item->is_published ? 'Published' : 'Draft' }}</span>
                        @endif
                    </div>
                    <form action="{{ route('admin.destroy', [$section, $item->id]) }}" method="POST" onsubmit="return confirm('Remove this item? This cannot be undone.');">
                        @csrf
                        @method('DELETE')
                        <button class="button button-small button-danger" type="submit">Delete</button>
                    </form>
                </article>
            @empty
                <div class="empty-state"><p>No {{ $section }} have been added yet.</p></div>
            @endforelse
        </div>
        {{ $items->links() }}
    </section>
@endsection
