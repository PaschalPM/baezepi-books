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
                'slug' => 'lest-you-forget',
                'title' => 'Lest You Forget',
                'subtitle' => 'A family’s buried past and the courage to remember it',
                'genre' => 'Literary fiction / family history',
                'pages' => 196,
                'summary' => 'A moving story told in prose and verse. As Elara uncovers her family’s buried history in the town of Oakhaven, Patrick Okeke explores inherited injustice, the pressure to conform, the language of love and why remembering is the first step towards a fairer future.',
                'cover_style' => 'clay',
                'topics' => ['identity'],
                'featured' => false,
            ],
            [
                'slug' => 'the-super-athletes-creed',
                'title' => 'The Super Athletes’ Creed',
                'subtitle' => 'The champion’s mindset, in sport and in life',
                'genre' => 'Sports / mindset',
                'pages' => 194,
                'summary' => 'A playbook for winning in sport and in life. Drawing on champions such as Simone Biles, Nadia Comăneci and Usain Bolt, Patrick Okeke explores the champion’s mindset, the seasons of an athlete’s life, the learn-earn-return philosophy, strong support systems and how to build a legacy beyond the game.',
                'cover_style' => 'ink',
                'topics' => ['success', 'ambition', 'leadership'],
                'featured' => false,
            ],
            [
                'slug' => 'who-is-fooling-who',
                'title' => 'Who Is Fooling Who',
                'subtitle' => 'Privilege, merit and the myth of the level playing field',
                'genre' => 'Education / social class',
                'pages' => 693,
                'summary' => 'A sharp, story-driven critique of meritocracy. Set at the prestigious Sterling University, Patrick Okeke exposes how inherited privilege hides behind the language of merit, how conservative, moderate and liberal camps alike keep the system in place, and what a fairer paradigm for education could look like.',
                'cover_style' => 'paper',
                'topics' => ['influence', 'identity'],
                'featured' => false,
            ],
            [
                'slug' => 'ad-valorem-faith-factor',
                'title' => 'Ad Valorem Faith Factor',
                'subtitle' => 'Faith, service and the value of a life given to others',
                'genre' => 'Faith / service',
                'pages' => 192,
                'summary' => 'An inspiring guide to putting faith into action. Patrick Okeke shows how discovering your unique gifts, building bridges with others and serving with humility can deepen your faith, strengthen your sense of self-worth and leave a lasting legacy.',
                'cover_style' => 'ochre',
                'topics' => ['identity', 'influence'],
                'featured' => false,
            ],
            [
                'slug' => 'giving-away-our-power',
                'title' => 'Giving Away Our Power',
                'subtitle' => 'Reclaim your choices, your creativity and your life',
                'genre' => 'Personal empowerment',
                'pages' => 196,
                'summary' => 'A guide to taking back control of your life. Through the stories of Elias, Anya and Elara, Patrick Okeke exposes the illusion of control and shows how self-awareness, conscious action, creativity and meaningful relationships help you create the life you want.',
                'cover_style' => 'forest',
                'topics' => ['identity', 'success'],
                'featured' => false,
            ],
            [
                'slug' => 'cheerful-healthy-hearts',
                'title' => 'Cheerful Healthy Hearts',
                'subtitle' => 'Gratitude, resilience and the joy of a well-lived life',
                'genre' => 'Wellbeing / gratitude',
                'pages' => 197,
                'summary' => 'A warm guide to lasting joy. Patrick Okeke explores how gratitude, courage in the face of challenges, kind and honest communication, a sense of purpose and spiritual practice nurture a heart that stays cheerful and healthy.',
                'cover_style' => 'clay',
                'topics' => ['identity'],
                'featured' => false,
            ],
            [
                'slug' => 'time-as-our-most-valuable-asset',
                'title' => 'Time as Our Most Valuable Asset',
                'subtitle' => 'Master your time and live with intention',
                'genre' => 'Time management / productivity',
                'pages' => 202,
                'summary' => 'A practical guide to making every hour count. Patrick Okeke covers proven techniques such as the Eisenhower matrix and the Pomodoro method, how to spot and seize opportunities, the ripple effect of positive actions and how to build a sustainable system for living with intention.',
                'cover_style' => 'forest',
                'topics' => ['success', 'ambition'],
                'featured' => false,
            ],
            [
                'slug' => 'why-can-bear-how',
                'title' => 'Why Can Bear How',
                'subtitle' => 'Find your why and live a life that fits it',
                'genre' => 'Self-discovery / purpose',
                'pages' => 130,
                'summary' => 'A short guide for anyone who looks successful on the outside and feels restless on the inside. Patrick Okeke shows how to listen to that unrest, uncover the “why” behind your life and let it shape how you work, create and choose.',
                'cover_style' => 'ink',
                'topics' => ['identity', 'success'],
                'featured' => false,
            ],
            [
                'slug' => 'beyond-the-beaten-path',
                'title' => 'Beyond the Beaten Path',
                'subtitle' => 'Backpacking through lesser-known treasures',
                'genre' => 'Travel / backpacking',
                'pages' => 91,
                'summary' => 'A practical guide for adventurous travellers. Patrick Okeke leads readers away from crowded tourist trails to the hidden corners of Eastern Europe and Southeast Asia, with tips on solo travel, eco-tourism, local food and festivals, and travelling responsibly.',
                'cover_style' => 'ochre',
                'topics' => ['identity'],
                'featured' => false,
            ],
            [
                'slug' => 'children-made-collateral-damage',
                'title' => 'Children Made Collateral Damage',
                'subtitle' => 'War, childhood and the fight for accountability',
                'genre' => 'War / children’s rights',
                'pages' => 471,
                'summary' => 'A searching account of what war does to children. From the Biafran Civil War to today’s conflicts, Patrick Okeke follows the stories of Fatima, Abeni and Joseph to show children’s suffering and resilience, and makes the case for support, education, justice and accountability.',
                'cover_style' => 'paper',
                'topics' => ['influence', 'identity'],
                'featured' => false,
            ],
            [
                'slug' => 'what-ignites-our-courage',
                'title' => 'What Ignites Our Courage',
                'subtitle' => 'Conquer fear, embrace risk and find your inner strength',
                'genre' => 'Courage / goal setting',
                'pages' => 187,
                'summary' => 'An empowering guide to the battle within. Drawing on the stories of people who triumphed over adversity, Patrick Okeke shows how to find your inner compass, set clear goals, overcome fear and self-doubt, and take the risks that lead to growth.',
                'cover_style' => 'clay',
                'topics' => ['success', 'ambition'],
                'featured' => false,
            ],
            [
                'slug' => 'purposeful-success',
                'title' => 'Purposeful Success',
                'subtitle' => 'Faith, purpose and the courage to lead',
                'genre' => 'Purpose / leadership',
                'pages' => 194,
                'summary' => 'A guide to success that means something. Patrick Okeke shows how aligning your actions with your core values, faith and gratitude builds resilience, helps you reach your potential and prepares you to lead others, with lessons from the life of Abraham Lincoln.',
                'cover_style' => 'forest',
                'topics' => ['success', 'leadership'],
                'featured' => false,
            ],
            [
                'slug' => 'good-health-is-moderation',
                'title' => 'Good Health Is Moderation',
                'subtitle' => 'Balance over extremes, and the occasional chocolate cake',
                'genre' => 'Health / wellbeing',
                'pages' => 188,
                'summary' => 'A witty, refreshing take on wellness. Patrick Okeke pokes fun at the extremes of modern health culture and makes the case for balance: manageable habits, enjoyable movement, sensible eating and a healthy mind as well as a healthy body.',
                'cover_style' => 'forest',
                'topics' => ['identity'],
                'featured' => false,
            ],
            [
                'slug' => 'rumor-mongering',
                'title' => 'Rumor Mongering',
                'subtitle' => 'Media bias, stereotypes and the stories we are told',
                'genre' => 'Media bias / social justice',
                'pages' => 198,
                'summary' => 'An exploration of how sensationalist reporting shapes the way we see whole communities. Through personal stories and community voices, Patrick Okeke takes apart damaging stereotypes and calls on readers to seek out other perspectives and push for fairer coverage.',
                'cover_style' => 'paper',
                'topics' => ['influence', 'identity'],
                'featured' => false,
            ],
            [
                'slug' => 'akata',
                'title' => 'Akata',
                'subtitle' => 'Legacy, identity and the power of community',
                'genre' => 'African diaspora / community',
                'pages' => 207,
                'summary' => 'The story of Anya, who turns despair into action in her South Central neighbourhood. As she fights for equity and fair representation, Patrick Okeke celebrates roots and identity, education and the unsung community activists who inspire others to challenge bias.',
                'cover_style' => 'ochre',
                'topics' => ['identity', 'influence'],
                'featured' => false,
            ],
        ];
    }
}
