<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * Nineteen more titles, added after the books already on the shelf. Run with:
 *
 *     php artisan db:seed --class=AdditionalBooksSeeder
 *
 * Like BookSeeder, books that already exist (matched by slug) are left alone, so edits made in /admin
 * survive a re-run. Price and opening question are not known yet; fill them in from /admin.
 * Drop a cover into database/seeders/covers/{slug}.webp before seeding to use it instead of the drawn cover.
 */
class AdditionalBooksSeeder extends Seeder
{
    public function run(): void
    {
        $position = (int) Book::max('position');

        foreach ($this->books() as $book) {
            if (Book::where('slug', $book['slug'])->exists()) {
                continue;
            }

            Book::create($book + [
                'year' => 2026,
                'cover_path' => $this->cover($book['slug']),
                'published' => true,
                'position' => ++$position,
            ]);
        }
    }

    /** Copy the bundled cover onto the public disk and return its stored path. */
    private function cover(string $slug): ?string
    {
        $source = database_path("seeders/covers/$slug.webp");
        $path = "covers/$slug.webp";

        if (! is_file($source)) {
            return null;
        }

        if (! Storage::disk('public')->exists($path)) {
            Storage::disk('public')->put($path, file_get_contents($source));
        }

        return $path;
    }

    private function books(): array
    {
        return [
            [
                'slug' => 'a-counsel-for-the-ages',
                'title' => 'A Counsel for the Ages',
                'subtitle' => 'Unity, resilience and the wisdom of the unbroken broom',
                'genre' => 'African folk tale / family drama',
                'pages' => 191,
                'summary' => 'In a village torn by discord, the elder Baba Ndidi watches his three sons, Kofi, Kwame and Kojo, turn on one another. Through timeless storytelling and the symbol of the unbroken broom, Patrick Okeke tells a moving tale of unity, tradition and the strength a community finds when it stands together.',
                'cover_style' => 'ochre',
                'topics' => ['identity', 'leadership'],
                'featured' => false,
            ],
            [
                'slug' => 'accomplishment-is-having-a-great-aim',
                'title' => 'Accomplishment Is Having a Great Aim',
                'subtitle' => 'Focused intention, resilience and ambitious goals',
                'genre' => 'Goal setting / achievement',
                'pages' => 190,
                'summary' => 'A practical guide to turning big ambitions into real results. Patrick Okeke shows how to nurture the seed of greatness within you, plan with purpose, build better habits, push through obstacles, simplify creatively and celebrate every step of growth.',
                'cover_style' => 'ink',
                'topics' => ['success', 'ambition'],
                'featured' => false,
            ],
            [
                'slug' => 'dei',
                'title' => 'DEI',
                'subtitle' => 'A challenge to the prevailing narratives on social justice',
                'genre' => 'Social commentary / DEI critique',
                'pages' => 176,
                'summary' => 'A deliberately provocative look at Diversity, Equity and Inclusion. Patrick Okeke questions narratives of perpetual victimhood, examines the historical context often left out of the debate and argues for honest dialogue and practical solutions to inequality.',
                'cover_style' => 'paper',
                'topics' => ['influence', 'identity'],
                'featured' => false,
            ],
            [
                'slug' => 'dont-find-fault-find-remedy',
                'title' => 'Don’t Find Fault, Find Remedy',
                'subtitle' => 'Turn negative thoughts into empowering beliefs',
                'genre' => 'Positive thinking / self-belief',
                'pages' => 195,
                'summary' => 'Stop dwelling on what is wrong and start fixing it. Drawing on neuroplasticity and practical psychology, Patrick Okeke shows how positive thinking, effective goals, self-belief and strong relationships help you overcome fear and keep your momentum through setbacks.',
                'cover_style' => 'clay',
                'topics' => ['success', 'identity'],
                'featured' => false,
            ],
            [
                'slug' => 'focusing-on-a-single-solitary-thing',
                'title' => 'Focusing on a Single Solitary Thing',
                'subtitle' => 'Beat distraction and find deep focus',
                'genre' => 'Focus / productivity',
                'pages' => 197,
                'summary' => 'In a world of constant notifications, focus is a superpower. Patrick Okeke explores why we get distracted, how to master your inner world, design a focus-friendly environment, set clear goals and use the neuroscience of peak performance to sustain deep focus for life.',
                'cover_style' => 'ink',
                'topics' => ['success', 'creativity'],
                'featured' => false,
            ],
            [
                'slug' => 'great-lessons-of-war-and-life',
                'title' => 'Great Lessons of War and Life',
                'subtitle' => 'A screenplay of guilt, survival and redemption',
                'genre' => 'Screenplay / war drama',
                'pages' => 40,
                'summary' => 'A powerful screenplay about Sergeant Elias Thorne, a soldier haunted by the friends he lost in battle. Between the chaos of war and the innocence of a young girl tending her garden, he discovers that true strength lies not in toughness but in healing and redemption.',
                'cover_style' => 'paper',
                'topics' => ['identity'],
                'featured' => false,
            ],
            [
                'slug' => 'home-stretch',
                'title' => 'Home Stretch',
                'subtitle' => 'High-stakes deals and the art of negotiation',
                'genre' => 'Negotiation / business fiction',
                'pages' => 187,
                'summary' => 'A gripping journey through high-stakes business deals. Through funding rounds, acquisitions, international partnerships, mergers and risky venture capital, Patrick Okeke shows how resilience, preparation and strategic thinking turn tough negotiations into lasting partnerships.',
                'cover_style' => 'forest',
                'topics' => ['leadership', 'influence', 'ambition'],
                'featured' => false,
            ],
            [
                'slug' => 'how-to-harness-this-great-force',
                'title' => 'How to Harness This Great Force',
                'subtitle' => 'The transforming power of your attitude',
                'genre' => 'Attitude / positive psychology',
                'pages' => 200,
                'summary' => 'Your attitude is the hidden force shaping your life. Patrick Okeke shows how to move from negativity to positivity, overcome perfectionism and fear, shape your reality proactively and keep learning, with practical exercises, worksheets and SMART goal templates.',
                'cover_style' => 'clay',
                'topics' => ['success', 'identity'],
                'featured' => false,
            ],
            [
                'slug' => 'i-am-doing-alright',
                'title' => 'I Am Doing Alright',
                'subtitle' => 'Self-acceptance, small victories and a little humour',
                'genre' => 'Humour / self-acceptance',
                'pages' => 175,
                'summary' => 'A funny, honest companion for anyone who is not quite winning at life, but is doing alright. Through everyday struggles, from battling the inner critic to celebrating tiny wins, Patrick Okeke shows how imperfection, resilience and humour lead to real self-acceptance.',
                'cover_style' => 'ochre',
                'topics' => ['identity'],
                'featured' => false,
            ],
            [
                'slug' => 'kindness-is-profoundness',
                'title' => 'Kindness Is Profoundness',
                'subtitle' => 'The ripple effect of compassion, in nature and in the city',
                'genre' => 'Kindness / compassion',
                'pages' => 192,
                'summary' => 'A heartfelt exploration of the quiet power of kindness. Following Elias from the solitude of nature to the rush of city life, Patrick Okeke shows how compassion shapes our authentic selves, builds resilience, fuels success and deepens love, one small act at a time.',
                'cover_style' => 'ochre',
                'topics' => ['identity', 'influence'],
                'featured' => false,
            ],
            [
                'slug' => 'not-afraid-of-storms',
                'title' => 'Not Afraid of Storms',
                'subtitle' => 'Embrace imperfection and grow through every setback',
                'genre' => 'Resilience / mindset',
                'pages' => 195,
                'summary' => 'Setbacks are part of the journey, not proof of failure. Patrick Okeke shows how to reframe hard times, let go of the need to be right, bounce back from disappointment, set a clear vision for your future and find gratitude and growth in every season.',
                'cover_style' => 'ink',
                'topics' => ['success', 'identity'],
                'featured' => false,
            ],
            [
                'slug' => 'propagandist',
                'title' => 'Propagandist',
                'subtitle' => 'Misinformation, media bias and the fight for truth',
                'genre' => 'Media / misinformation',
                'pages' => 194,
                'summary' => 'In the small town of Havenwood, Sarah uncovers a sophisticated web of misinformation dividing her community. Patrick Okeke explores echo chambers, media bias and propaganda, and shows how honest dialogue and media literacy can bridge divides and restore trust.',
                'cover_style' => 'paper',
                'topics' => ['influence'],
                'featured' => false,
            ],
            [
                'slug' => 'right-living-is-excellence',
                'title' => 'Right Living Is Excellence',
                'subtitle' => 'Purpose, patience and the ethics of a life well lived',
                'genre' => 'Ethics / purposeful living',
                'pages' => 195,
                'summary' => 'A guide to living with purpose and integrity. Drawing on ancient philosophy and modern psychology, Patrick Okeke shows how to define your north star, act with intention, practise patience, pursue ethical excellence, make sound judgments and give wise counsel to others.',
                'cover_style' => 'forest',
                'topics' => ['leadership', 'identity'],
                'featured' => false,
            ],
            [
                'slug' => 'scapegoating-of-a-race',
                'title' => 'Scapegoating of a Race',
                'subtitle' => 'Systemic oppression, resilience and a path forward',
                'genre' => 'Race / social justice',
                'pages' => 203,
                'summary' => 'Through the struggles and resilience of African American families in Havenwood, Georgia, Patrick Okeke reveals the deep scars of systemic oppression, draws parallels with the pandemic years, examines the barriers that remain and charts a hopeful path forward.',
                'cover_style' => 'clay',
                'topics' => ['identity', 'influence'],
                'featured' => false,
            ],
            [
                'slug' => 'the-first-step-to-becoming',
                'title' => 'The First Step to Becoming',
                'subtitle' => 'Belief, habits and the psychology of lasting change',
                'genre' => 'Self-improvement / habits',
                'pages' => 195,
                'summary' => 'Unlock the psychology behind real change. Patrick Okeke shows how belief shapes your reality, how to tame your inner critic, build success habits, take consistent action and connect with passion and purpose to create the life you want.',
                'cover_style' => 'ink',
                'topics' => ['success', 'ambition'],
                'featured' => false,
            ],
            [
                'slug' => 'the-importance-of-imagination',
                'title' => 'The Importance of Imagination',
                'subtitle' => 'Turn your inner vision into reality',
                'genre' => 'Creativity / visualization',
                'pages' => 197,
                'summary' => 'Imagination is the starting point of every achievement. Patrick Okeke shows how to strengthen your imaginative muscle, turn vivid visions into concrete plans, harness positive thinking and build a supportive network that helps your ideas take flight.',
                'cover_style' => 'clay',
                'topics' => ['creativity', 'success'],
                'featured' => false,
            ],
            [
                'slug' => 'the-journey-is-the-reward',
                'title' => 'The Journey Is the Reward',
                'subtitle' => 'Redefine success and enjoy every step of the climb',
                'genre' => 'Success / personal growth',
                'pages' => 193,
                'summary' => 'Through the stories of Anya, Mateo and Isabelle, Patrick Okeke redefines what success really means. Learn to unlock self-belief, plan strategically, keep learning, balance personal and professional fulfilment and enjoy a lifetime of meaningful achievement.',
                'cover_style' => 'ochre',
                'topics' => ['success', 'ambition'],
                'featured' => false,
            ],
            [
                'slug' => 'the-key-to-why-things-change',
                'title' => 'The Key to Why Things Change',
                'subtitle' => 'Resilience, self-compassion and the power of intention',
                'genre' => 'Personal change / growth mindset',
                'pages' => 192,
                'summary' => 'Why do some changes last while others fade? Patrick Okeke explores the inner architecture of change: consistent action, a growth mindset, aligned intentions and strong support systems, with practical tools to help you sustain change and live your best life.',
                'cover_style' => 'forest',
                'topics' => ['success', 'identity'],
                'featured' => false,
            ],
            [
                'slug' => 'the-wakeup-call',
                'title' => 'The Wakeup Call',
                'subtitle' => 'A screenplay of failure, resolve and Abraham Lincoln’s rise',
                'genre' => 'Screenplay / historical drama',
                'pages' => 46,
                'summary' => 'A gripping screenplay about the young Abraham Lincoln. Buried in debt, grieving loss and facing failure, he finds the resolve to rise, defend justice and fight for equality in a fractured nation, proving that setbacks can be the start of greatness.',
                'cover_style' => 'paper',
                'topics' => ['leadership', 'ambition'],
                'featured' => false,
            ],
            [
                'slug' => 'things-with-meaning-and-life',
                'title' => 'Things with Meaning and Life',
                'subtitle' => 'Turn setbacks into stepping stones toward a purposeful life',
                'genre' => 'Purpose / meaningful living',
                'pages' => 188,
                'summary' => 'Discover how setbacks can become stepping stones to a fulfilling life. Patrick Okeke shows how to pursue purpose, master your emotions, apply positive psychology, live with intention and build a legacy through service, resilience and strong relationships.',
                'cover_style' => 'ochre',
                'topics' => ['identity', 'success'],
                'featured' => false,
            ],
            [
                'slug' => 'tranquility-within-ourselves',
                'title' => 'Tranquility Within Ourselves',
                'subtitle' => 'Mindfulness, dreams and the path to inner peace',
                'genre' => 'Mindfulness / inner peace',
                'pages' => 198,
                'summary' => 'A gentle guide to finding the sanctuary within. Patrick Okeke explores mindfulness, gratitude and self-compassion, dream interpretation, creative expression and forgiveness, with practical ways to bring lasting peace into everyday life.',
                'cover_style' => 'forest',
                'topics' => ['identity', 'creativity'],
                'featured' => false,
            ],
            [
                'slug' => 'transforming-apathy-into-movement',
                'title' => 'Transforming Apathy into Movement',
                'subtitle' => 'Ignite your passion and live with purpose',
                'genre' => 'Motivation / purpose',
                'pages' => 194,
                'summary' => 'A powerful guide for anyone ready to break free from apathy. With exercises and insights, Patrick Okeke shows how to spark desire, harness emotion, find your purpose and use practical strategies for change to build an extraordinary life.',
                'cover_style' => 'ink',
                'topics' => ['ambition', 'success'],
                'featured' => false,
            ],
        ];
    }
}
