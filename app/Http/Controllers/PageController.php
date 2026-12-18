<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('home');
    }

    public function show(string $page): View
    {
        $pages = [
            'about' => [
                'eyebrow' => 'A little about us',
                'title' => 'Physics makes more sense when you can see the why.',
                'intro' => 'Initiation of Physics is a learning space for curious students. We make room for clear explanations, useful practice and the confidence to ask good questions.',
                'cards' => [
                    ['number' => '01', 'title' => 'Start with understanding', 'copy' => 'Build the idea first, then connect it to the equations.'],
                    ['number' => '02', 'title' => 'Learn at your pace', 'copy' => 'Come back to notes and examples whenever you need a refresher.'],
                    ['number' => '03', 'title' => 'Practice with purpose', 'copy' => 'Use short quizzes to find what you know and what to revisit.'],
                ],
            ],
            'notes' => [
                'eyebrow' => 'Study library',
                'title' => 'Notes that make revision feel lighter.',
                'intro' => 'Topic-by-topic study notes are being prepared. Sign in to keep your learning in one place as new resources are added.',
                'cards' => [
                    ['number' => '01', 'title' => 'Mechanics', 'copy' => 'Motion, forces, work, energy and momentum.'],
                    ['number' => '02', 'title' => 'Waves', 'copy' => 'Wave properties, sound and the behaviour of light.'],
                    ['number' => '03', 'title' => 'Electricity', 'copy' => 'Charge, circuits, fields and electromagnetic ideas.'],
                ],
            ],
            'classes' => [
                'eyebrow' => 'Learn together',
                'title' => 'A class for every curious mind.',
                'intro' => 'Class schedules and lesson materials will appear here. Get in touch to ask about upcoming classes and the right level for you.',
                'cards' => [
                    ['number' => '01', 'title' => 'Foundations', 'copy' => 'Build a strong base in measurement, motion and forces.'],
                    ['number' => '02', 'title' => 'Core topics', 'copy' => 'Work through waves, electricity, energy and more.'],
                    ['number' => '03', 'title' => 'Exam practice', 'copy' => 'Bring concepts together with guided problem solving.'],
                ],
            ],
            'gallery' => [
                'eyebrow' => 'Physics in pictures',
                'title' => 'Big ideas, made visible.',
                'intro' => 'A gallery of class moments and demonstrations is on its way. For now, explore a few of the ideas we love to bring to life.',
                'cards' => [
                    ['number' => '01', 'title' => 'Motion', 'copy' => 'Follow the path of an object and see how its motion changes.'],
                    ['number' => '02', 'title' => 'Light', 'copy' => 'Trace reflection and refraction from ray to ray.'],
                    ['number' => '03', 'title' => 'Circuits', 'copy' => 'Make the invisible movement of charge easier to picture.'],
                ],
            ],
            'blog' => [
                'eyebrow' => 'From the notebook',
                'title' => 'Small ideas that change how you learn.',
                'intro' => 'Short reads on the habits, questions and surprising connections that make physics more approachable.',
                'cards' => [
                    ['number' => '01', 'title' => 'What are the units telling you?', 'copy' => 'A quick way to use dimensions as a second check on your working.'],
                    ['number' => '02', 'title' => 'Draw the forces before the maths', 'copy' => 'Why a simple free-body diagram can make a tricky question clearer.'],
                    ['number' => '03', 'title' => 'Getting unstuck is part of learning', 'copy' => 'A practical routine for finding the next useful step in a problem.'],
                ],
            ],
        ];

        abort_unless(isset($pages[$page]), 404);

        return view('pages.show', ['page' => $pages[$page], 'slug' => $page]);
    }
}
