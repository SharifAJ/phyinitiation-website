<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use App\Models\GalleryItem;
use App\Models\LearningNote;
use App\Models\PhysicsQuiz;
use App\Models\QuizQuestion;
use App\Models\RecordedClass;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PhysicsContentSeeder extends Seeder
{
    public function run(): void
    {
        $notes = [
            [
                'title' => 'Units, dimensions and errors',
                'slug' => 'units-dimensions-errors',
                'grade' => '11',
                'summary' => 'SI base units, dimensional checks, significant figures and error rules.',
                'body' => <<<'MARKDOWN'
## Physical quantities and units
A physical quantity is written as a numerical value multiplied by a unit. The SI system has seven base units: length (metre, m), mass (kilogram, kg), time (second, s), electric current (ampere, A), temperature (kelvin, K), amount of substance (mole, mol), and luminous intensity (candela, cd).

## Dimensions
Dimensions show how a quantity depends on base quantities. Use **M** for mass, **L** for length and **T** for time.

- Velocity: **[L T^-1]**
- Acceleration: **[L T^-2]**
- Force: **[M L T^-2]**
- Energy: **[M L^2 T^-2]**
- Power: **[M L^2 T^-3]**
- Pressure: **[M L^-1 T^-2]**

### Principle of homogeneity
Every term added or equated in a correct equation has the same dimensions. For example, in `s = ut + 1/2 at^2`, each term has the dimension of length: `[L]`.

Dimensional analysis can check whether an equation is consistent and can help derive how variables may be related. It cannot determine numerical constants such as 2 or π, nor distinguish between different quantities with identical dimensions.

## Significant figures
All non-zero digits are significant. Zeros between non-zero digits are significant; leading zeros are not. In multiplication and division, round the result to the same number of significant figures as the least precise input. In addition and subtraction, round to the least precise decimal place.

## Measurement errors
For a measured value `x ± Δx`, the fractional error is `Δx / x` and the percentage error is `100 × Δx / x`.

For `z = a × b` or `z = a / b`, the maximum fractional error is approximately `Δz/z = Δa/a + Δb/b`. If `z = a^n`, then `Δz/z ≈ |n| × Δa/a`.

### Practice
1. Find the dimensions of the gravitational constant `G` from `F = Gm1m2/r^2`. **Answer:** `[M^-1 L^3 T^-2]`.
2. The radius of a sphere has a 2% error. Estimate the percentage error in its volume. **Answer:** `3 × 2% = 6%`.
MARKDOWN,
            ],
            [
                'title' => 'Laws of motion',
                'slug' => 'laws-of-motion',
                'grade' => '11',
                'summary' => 'Newton’s three laws, momentum, friction and free-body diagrams.',
                'body' => <<<'MARKDOWN'
## Newton’s first law
An object remains at rest or continues with constant velocity unless a resultant external force acts on it. This tendency to resist a change in motion is called **inertia**.

## Newton’s second law
The resultant force equals the rate of change of momentum. For constant mass:

**F = ma**

The SI unit of force is the newton (N): `1 N = 1 kg m s^-2`. A 2 kg trolley accelerating at 3 m s^-2 has a resultant force of 6 N.

## Newton’s third law
When body A exerts a force on body B, body B exerts an equal and opposite force on body A. The pair acts on **different bodies**, so the forces do not cancel each other on one object.

## Drawing a free-body diagram
1. Isolate the object you are analysing.
2. Draw and label every external force: weight, normal reaction, tension, thrust, drag or friction.
3. Choose positive directions and resolve angled forces into components.
4. Apply `ΣF = ma` separately along each axis.

On a level surface, weight is `mg` downward and the normal reaction is often `mg` upward when there is no vertical acceleration. Friction opposes relative motion or the tendency to move; it is not always equal to `μN` unless the surfaces are sliding or the limiting value is reached.

## Momentum and impulse
Momentum is `p = mv`, measured in kg m s^-1. Impulse is the change in momentum: `J = Δp = FΔt` for a constant force. In an isolated system, total momentum before an interaction equals total momentum after it.

### Worked example
A 0.20 kg ball moving at 10 m s^-1 is brought to rest in 0.05 s. Its change in momentum is `0 - (0.20 × 10) = -2 kg m s^-1`. The average force is `-2 / 0.05 = -40 N`; the negative sign means the force acts opposite to the original motion.

### Check your understanding
For a projectile returning to its launch height with negligible air resistance, horizontal velocity stays constant while vertical velocity changes due to gravity.
MARKDOWN,
            ],
            [
                'title' => 'Current electricity',
                'slug' => 'current-electricity',
                'grade' => '12',
                'summary' => 'Ohm’s law, cell emf, internal resistance, Kirchhoff’s rules and bridges.',
                'body' => <<<'MARKDOWN'
## Current and potential difference
Electric current is the rate of flow of charge: `I = ΔQ/Δt`. Potential difference is the energy transferred per unit charge: `V = W/Q`.

For an ohmic conductor at constant temperature, **V = IR**, where `R` is resistance in ohms (Ω). Resistance depends on material and geometry; for a uniform wire, `R = ρL/A`.

## Resistors in circuits
In series, the current is the same through every component and `R_total = R1 + R2 + ...`. In parallel, the potential difference is the same across each branch and `1/R_total = 1/R1 + 1/R2 + ...`.

For 6 Ω and 3 Ω in parallel: `1/R = 1/6 + 1/3 = 1/2`, so `R = 2 Ω`.

## Cells and internal resistance
The emf `E` is the energy supplied per coulomb by a source. A cell with internal resistance `r` delivering current `I` has terminal voltage:

**V = E - Ir**

The lost volts are `Ir`. A graph of terminal voltage against current has intercept `E` and gradient `-r`.

## Kirchhoff’s rules
- **Junction rule:** total current entering a junction equals total current leaving it (conservation of charge).
- **Loop rule:** the signed sum of potential changes around a closed loop is zero (conservation of energy).

Choose a direction around each loop and keep the sign convention consistent. A negative calculated current means its actual direction is opposite to the direction you assumed.

## Electrical power
`P = VI`. Using Ohm’s law gives `P = I²R` or `P = V²/R`. A 12 V device drawing 2 A uses `24 W`.

### Wheatstone bridge
A balanced bridge has no current through the galvanometer. For arms `P`, `Q`, `R` and `S`, the balance condition is `P/Q = R/S`. This lets an unknown resistance be determined by comparison.
MARKDOWN,
            ],
            [
                'title' => 'Ray optics',
                'slug' => 'ray-optics',
                'grade' => '12',
                'summary' => 'Refraction, lenses, total internal reflection and prism dispersion.',
                'body' => <<<'MARKDOWN'
## Refraction
Refraction is the change in direction of light when its speed changes between media. The frequency remains constant at a boundary; wavelength changes. Snell’s law is:

**n1 sin(i) = n2 sin(r)**

The refractive index is `n = c/v`, where `c` is the speed of light in vacuum and `v` is its speed in the medium. A ray entering a higher-index medium bends towards the normal.

## Lenses
A converging (convex) lens brings parallel rays to its principal focus. A diverging (concave) lens spreads parallel rays as if they came from a virtual focus.

Using the Cartesian sign convention, the thin-lens equation is `1/f = 1/v - 1/u`, and magnification is `m = v/u = h_i/h_o`. Draw a principal-ray diagram to check whether the image is real or virtual and upright or inverted.

## Total internal reflection
Total internal reflection occurs only when light travels from a higher refractive index to a lower one and the angle of incidence exceeds the critical angle. At the critical angle, `sin(C) = n2/n1`.

Optical fibres use repeated total internal reflection to guide light. They are used in communications and medical instruments.

## Dispersion by a prism
White light contains a range of wavelengths. The refractive index of glass varies slightly with wavelength, so each colour refracts by a different amount. Violet light generally deviates more than red light. The separation of colours is called **dispersion**.

### Worked check
If light travels from glass (`n = 1.50`) into air (`n ≈ 1.00`), then `sin(C) = 1.00/1.50`. The critical angle is approximately `41.8°`. Total internal reflection requires an incidence angle greater than this.
MARKDOWN,
            ],
        ];

        foreach ($notes as $order => $note) {
            LearningNote::updateOrCreate(
                ['slug' => $note['slug']],
                [...$note, 'sort_order' => $order + 1, 'is_published' => true],
            );
        }

        $classes = [
            ['title' => 'Refraction of light', 'slug' => 'refraction-of-light', 'topic' => 'Optics', 'grade' => '12', 'summary' => 'Follow a ray through a boundary and connect the diagram to Snell’s law.', 'lesson_notes' => 'Draw the normal first. Mark the incident angle and refracted angle from the normal, not from the surface. Then apply n1 sin(i) = n2 sin(r).'],
            ['title' => 'Wave motion', 'slug' => 'wave-motion', 'topic' => 'Waves', 'grade' => '11', 'summary' => 'Read a wave diagram and relate frequency, wavelength and speed.', 'lesson_notes' => 'Use v = fλ. Amplitude describes the maximum displacement; wavelength is the distance between successive points in phase.'],
            ['title' => 'Simple harmonic motion', 'slug' => 'simple-harmonic-motion', 'topic' => 'Oscillations', 'grade' => '12', 'summary' => 'Understand restoring force, period and energy in oscillations.', 'lesson_notes' => 'In SHM, acceleration is proportional to displacement and directed towards equilibrium: a = -ω²x. For a simple pendulum at small angles, T = 2π√(L/g).'],
            ['title' => 'Projectile motion', 'slug' => 'projectile-motion', 'topic' => 'Mechanics', 'grade' => '11', 'summary' => 'Separate horizontal and vertical motion to solve a projectile problem.', 'lesson_notes' => 'Resolve launch speed into ux = u cos θ and uy = u sin θ. Horizontal acceleration is zero; vertical acceleration is -g. Treat the two directions separately and join them with time.'],
        ];

        foreach ($classes as $class) {
            RecordedClass::updateOrCreate(
                ['slug' => $class['slug']],
                [...$class, 'members_only' => false, 'is_published' => true],
            );
        }

        $quizzes = [
            [
                'title' => 'Motion and forces', 'slug' => 'motion-and-forces', 'grade' => '11', 'duration_minutes' => 8,
                'summary' => 'Eight questions on Newton’s laws, graphs, projectiles and momentum.',
                'questions' => [
                    ['The SI unit of force is', ['joule', 'newton', 'watt', 'pascal'], 1, 'Force is measured in newtons: 1 N = 1 kg m s^-2.'],
                    ['A body moving with uniform velocity has acceleration equal to', ['zero', '9.8 m/s²', 'its velocity', 'a non-zero constant'], 0, 'Acceleration is the rate of change of velocity. Constant velocity means no change, so acceleration is zero.'],
                    ['A 2 kg body has acceleration 3 m/s². The net force on it is', ['1.5 N', '5 N', '6 N', '9 N'], 2, 'Newton’s second law gives F = ma = 2 × 3 = 6 N.'],
                    ['The slope of a velocity-time graph gives', ['displacement', 'acceleration', 'speed', 'momentum'], 1, 'The gradient is change in velocity divided by change in time, which is acceleration.'],
                    ['At the highest point of a projectile launched at an angle, its velocity is', ['zero', 'vertical', 'horizontal', 'equal to the launch velocity'], 2, 'The vertical component is momentarily zero, while the horizontal component remains unchanged when air resistance is neglected.'],
                    ['Ignoring air resistance, the range on level ground is greatest at a launch angle of', ['30°', '45°', '60°', '90°'], 1, 'For a fixed launch speed on level ground, R = u² sin(2θ)/g is greatest when 2θ = 90°.'],
                    ['The dimensions of momentum are', ['[M L T^-1]', '[M L T^-2]', '[M L² T^-2]', '[M L^-1 T^-1]'], 0, 'Momentum p = mv, so its dimensions are [M][L T^-1] = [M L T^-1].'],
                    ['Action and reaction forces', ['act on the same body', 'act on different bodies', 'are unequal', 'act only at rest'], 1, 'Newton’s third-law forces are equal and opposite, but act on different bodies.'],
                ],
            ],
            [
                'title' => 'Current electricity', 'slug' => 'current-electricity', 'grade' => '12', 'duration_minutes' => 8,
                'summary' => 'Six questions on resistance, circuit rules, cells and electrical power.',
                'questions' => [
                    ['For an ohmic conductor at constant temperature, the V-I relationship is', ['V is proportional to I', 'V is proportional to I²', 'V is independent of I', 'I is proportional to V²'], 0, 'Ohm’s law states V = IR when temperature and other physical conditions remain constant.'],
                    ['In a series circuit, which quantity is the same through each component?', ['Potential difference', 'Current', 'Resistance', 'Power'], 1, 'There is only one path for charge in a series circuit, so current is the same throughout.'],
                    ['Two resistors of 6 Ω and 3 Ω are connected in parallel. Their equivalent resistance is', ['9 Ω', '4.5 Ω', '2 Ω', '1 Ω'], 2, '1/R = 1/6 + 1/3 = 1/2, so R = 2 Ω.'],
                    ['A cell of emf E and internal resistance r supplies current I. Its terminal voltage is', ['E + Ir', 'E - Ir', 'Ir - E', 'E/I'], 1, 'While supplying current, the terminal voltage is E - Ir because Ir is lost inside the cell.'],
                    ['A 4 Ω resistor carries a current of 2 A. Its power is', ['2 W', '8 W', '16 W', '32 W'], 2, 'P = I²R = 2² × 4 = 16 W.'],
                    ['Kirchhoff’s junction rule follows from conservation of', ['energy', 'charge', 'mass', 'momentum'], 1, 'Charge does not accumulate at an ideal junction, so current entering equals current leaving.'],
                ],
            ],
            [
                'title' => 'Ray optics', 'slug' => 'ray-optics', 'grade' => '12', 'duration_minutes' => 8,
                'summary' => 'Six questions on refraction, lenses, critical angle and dispersion.',
                'questions' => [
                    ['Snell’s law for refraction at a boundary is', ['n1 cos(i) = n2 cos(r)', 'n1 sin(i) = n2 sin(r)', 'n1/i = n2/r', 'n1 + i = n2 + r'], 1, 'Angles are measured from the normal: n1 sin(i) = n2 sin(r).'],
                    ['Total internal reflection can occur when light travels', ['from a rarer to denser medium at any angle', 'from a denser to rarer medium above the critical angle', 'only through a prism', 'at normal incidence'], 1, 'The ray must travel from higher refractive index to lower and the incidence angle must exceed the critical angle.'],
                    ['A convex lens makes a parallel beam of light', ['diverge from its optical centre', 'converge at its principal focus', 'reflect back along itself', 'travel slower in air'], 1, 'A converging (convex) lens brings parallel rays to its principal focus.'],
                    ['The lens formula with the Cartesian sign convention is', ['1/f = 1/v - 1/u', '1/f = 1/u + 1/v', 'f = u + v', '1/u = 1/f - v'], 0, 'With the Cartesian sign convention, 1/f = 1/v - 1/u.'],
                    ['When white light disperses through a glass prism, which colour usually deviates most?', ['Red', 'Yellow', 'Green', 'Violet'], 3, 'Glass has a greater refractive index for violet light than for red, so violet usually deviates more.'],
                    ['If the critical angle for a glass-air boundary is C, then the refractive index of glass is approximately', ['sin(C)', '1/sin(C)', 'cos(C)', 'tan(C)'], 1, 'At the critical angle, sin(C) = n_air/n_glass. Taking n_air ≈ 1 gives n_glass ≈ 1/sin(C).'],
                ],
            ],
        ];

        foreach ($quizzes as $quizData) {
            $questions = $quizData['questions'];
            unset($quizData['questions']);

            $quiz = PhysicsQuiz::updateOrCreate(
                ['slug' => $quizData['slug']],
                [...$quizData, 'is_published' => true],
            );

            foreach ($questions as $index => [$prompt, $options, $correctOption, $explanation]) {
                QuizQuestion::updateOrCreate(
                    ['physics_quiz_id' => $quiz->id, 'position' => $index + 1],
                    [
                        'prompt' => $prompt,
                        'options' => $options,
                        'correct_option' => $correctOption,
                        'explanation' => $explanation,
                    ],
                );
            }
        }

        $posts = [
            [
                'title' => 'A revision routine that works for physics',
                'slug' => 'a-revision-routine-that-works-for-physics',
                'excerpt' => 'Revisit a chapter the same day you learn it, then again after a few days and after two weeks.',
                'body' => <<<'MARKDOWN'
## Use spaced practice, not one long reread
After a lesson, close the book and write down the main idea from memory. Then check the notes and fill the gaps. A short retrieval attempt tells you more than highlighting a page again.

### A simple three-pass routine
1. **The same day:** write the key definitions and one example without looking.
2. **A few days later:** solve two questions from the topic, including one you have not seen before.
3. **After about two weeks:** mix the topic with an older one. Explain why each equation applies before substituting numbers.

Keep an error log. For every missed question, note whether the issue was a concept, a diagram, a unit, an algebra step or an assumption. Rework the question after a day rather than copying the solution immediately.

Short, regular sessions make it easier to notice what you understand and what still needs attention.
MARKDOWN,
            ],
            [
                'title' => 'Why does a prism split white light?',
                'slug' => 'why-does-a-prism-split-white-light',
                'excerpt' => 'White light contains a range of colours, and glass refracts different wavelengths by slightly different amounts.',
                'body' => <<<'MARKDOWN'
White light is a mixture of colours with different wavelengths. When it enters glass, each wavelength travels at a slightly different speed because the refractive index of glass depends on wavelength.

The amount of bending is governed by refraction. Snell’s law, `n1 sin(i) = n2 sin(r)`, links the incident and refracted angles to the refractive indices on either side of a boundary.

In ordinary glass, violet light has a slightly higher refractive index than red light. Violet therefore changes direction more, while red changes direction less. After two refractions in a prism, the colours spread into a spectrum. This separation is called **dispersion**.

Raindrops do something similar, together with internal reflection, to make a rainbow. The different colours leave a drop at different angles, so an observer sees a spread of colour rather than one white ray.
MARKDOWN,
            ],
            [
                'title' => 'How to solve a numerical problem in physics',
                'slug' => 'how-to-solve-a-numerical-problem-in-physics',
                'excerpt' => 'Read the question twice, write down what is given with units, and draw a diagram before choosing an equation.',
                'body' => <<<'MARKDOWN'
## A repeatable method
1. **Read the question twice.** On the second read, identify exactly what is being asked.
2. **List the known quantities with units.** Convert values to SI units before substituting.
3. **Draw a diagram.** For mechanics, show the object, directions and forces. For optics, draw the normal and label the angles.
4. **Choose a relationship.** Write the equation symbolically first and check that it connects the known values to the unknown.
5. **Substitute and calculate.** Keep units through the working and round only at the end.
6. **Check the answer.** Use dimensions, sign, significant figures and a quick estimate to see whether it is reasonable.

### Example
A 3 kg trolley speeds up from rest to 4 m/s in 2 s. Its acceleration is `(4 - 0)/2 = 2 m/s²`. The resultant force is `F = ma = 3 × 2 = 6 N`.

If a result has the wrong units or direction, revisit the model before repeating the arithmetic.
MARKDOWN,
            ],
        ];

        foreach ($posts as $index => $post) {
            BlogPost::updateOrCreate(
                ['slug' => $post['slug']],
                [...$post, 'published_at' => now()->subDays(3 - $index), 'is_published' => true],
            );
        }

        $gallery = [
            ['caption' => 'Dispersion of white light by a prism', 'illustration_key' => 'prism-dispersion'],
            ['caption' => 'Image formation by a convex lens', 'illustration_key' => 'convex-lens'],
            ['caption' => 'Electric field lines of a dipole', 'illustration_key' => 'electric-dipole'],
            ['caption' => 'Interference of waves from two sources', 'illustration_key' => 'wave-interference'],
            ['caption' => 'Standing waves on a string', 'illustration_key' => 'standing-waves'],
            ['caption' => 'A simple pendulum', 'illustration_key' => 'pendulum'],
            ['caption' => 'A cell with internal resistance', 'illustration_key' => 'internal-resistance'],
            ['caption' => 'Electron transitions in hydrogen', 'illustration_key' => 'hydrogen-spectrum'],
            ['caption' => 'Planetary orbits (not to scale)', 'illustration_key' => 'planetary-orbits'],
        ];

        foreach ($gallery as $index => $item) {
            GalleryItem::updateOrCreate(
                ['illustration_key' => $item['illustration_key']],
                [...$item, 'sort_order' => $index + 1, 'is_published' => true],
            );
        }
    }
}
