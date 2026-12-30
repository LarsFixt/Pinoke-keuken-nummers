<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\MenuLayout;
use App\Models\MenuItem;
use App\Models\MenuScreen;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Loads the menu as it was on the static Yodeck templates. Does nothing when there already is a menu,
 * so it is safe to run on every deployment:
 * php artisan db:seed --class=MenuSeeder --force
 */
class MenuSeeder extends Seeder
{
    private const string ALLERGY_FOOTER = 'Heeft u een allergie? Laat het ons weten';

    public function run(): void
    {
        if (MenuScreen::query()->exists() || MenuItem::query()->exists()) {
            $this->command?->warn('There already is a menu, nothing was changed.');

            return;
        }

        DB::transaction(function (): void {
            $itemIds = array_map(
                fn (array $attributes): int => MenuItem::query()->create($attributes)->id,
                $this->items(),
            );

            foreach ($this->screens() as $screenPosition => $screenData) {
                $sections = $screenData['sections'];
                unset($screenData['sections']);

                $screen = MenuScreen::query()->create([...$screenData, 'position' => $screenPosition]);

                foreach ($sections as $sectionPosition => $sectionData) {
                    $section = $screen->sections()->create([
                        'name' => $sectionData['name'] ?? null,
                        'note' => $sectionData['note'] ?? null,
                        'position' => $sectionPosition,
                    ]);

                    foreach ($sectionData['items'] as $itemPosition => $itemKey) {
                        $section->items()->attach($itemIds[$itemKey], ['position' => $itemPosition]);
                    }
                }
            }
        });
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    private function items(): array
    {
        return [
            'carpaccio' => ['name' => 'Carpaccio', 'description' => 'truffelmayo, Parmezaan', 'price_cents' => 560],
            'bal' => ['name' => 'Broodje Bal gehakt', 'price_cents' => 560, 'is_new' => true],
            'zalm' => ['name' => 'Broodje Zalm', 'description' => 'avocado, mierikswortelsaus, sla', 'price_cents' => 560, 'is_new' => true],
            'kip-kerrie' => ['name' => 'Broodje Kip Kerrie', 'price_cents' => 560],
            'gezond' => ['name' => 'Broodje Gezond', 'price_cents' => 495, 'is_vegetarian' => true],
            'brie' => ['name' => 'Broodje Brie', 'description' => 'walnoten & honing', 'price_cents' => 560],

            'tosti-kaas' => ['name' => 'Tosti Kaas', 'price_cents' => 305],
            'tosti-ham-kaas' => ['name' => 'Tosti Ham/Kaas', 'description' => '(glutenvrij mogelijk)', 'price_cents' => 305],
            'panini-caprese' => ['name' => 'Panini Caprese', 'price_cents' => 510],
            'panini-kip' => ['name' => 'Panini Kip, Kaas, Pesto', 'price_cents' => 510],

            'frites' => ['name' => 'Frites', 'price_cents' => 395, 'is_vegetarian' => true],
            'kroket' => ['name' => 'Kroket', 'price_cents' => 250, 'bun_price_cents' => 320],
            'frikandel' => ['name' => 'Frikandel', 'price_cents' => 245, 'bun_price_cents' => 320],
            'kaassouffle' => ['name' => 'Kaassoufflé', 'price_cents' => 245, 'bun_price_cents' => 320, 'is_vegetarian' => true],
            'loaded-fries' => ['name' => 'Loaded Fries', 'description' => '(Bacon & Cheddar) / (Truffelmayo)', 'price_cents' => 550, 'is_new' => true],
            'bittergarnituur-10' => ['name' => 'Bittergarnituur 10 stuks', 'price_cents' => 875],
            'bittergarnituur-50' => ['name' => 'Bittergarnituur 50 stuks', 'price_cents' => 4250],

            'snoeprepen' => ['name' => 'Snoeprepen & Dextro', 'price_cents' => 170],
            'haribo' => ['name' => 'Haribo', 'price_cents' => 170],
            'chips' => ['name' => 'Chips', 'price_cents' => 170],
            'muslirepen' => ['name' => 'Muslirepen', 'price_cents' => 260],

            'chefs-special' => ['name' => "Chef's special", 'description' => 'wisselend gerecht naar keuze van de chef', 'price_cents' => 1475],
            'pinoke-burger' => ['name' => 'Pinoké burger', 'description' => 'sla, tomaat, kaas en frites', 'price_cents' => 1450],
            'vegetarische-burger' => ['name' => 'Vegetarische burger', 'description' => 'sla, tomaat, kaas en frites', 'price_cents' => 1475, 'is_vegetarian' => true],
            'sate' => ['name' => 'Saté van kippendijen', 'description' => 'sla, friet, kroepoek en saté saus', 'price_cents' => 1475],
            'pasta-pesto-kip' => ['name' => 'Pasta pesto met kip', 'description' => 'pijnboompitten, cherry tomaten, Parmezaan', 'price_cents' => 1350],
            'pasta-pesto-vega' => ['name' => 'Pasta pesto vegetarisch', 'description' => 'pijnboompitten, cherry tomaten, Parmezaan', 'price_cents' => 1350, 'is_vegetarian' => true],
            'pasta-bolognese' => ['name' => 'Pasta bolognese', 'description' => 'gehakt in tomatensaus, Parmezaan', 'price_cents' => 1350],
            'pizza' => ['name' => 'Pizza Margherita, Pepperoni', 'price_cents' => 1090],
            'caesar-salade' => ['name' => 'Caesar salade', 'description' => 'Romaine sla, kip, croutons, Parmezaan, ei', 'price_cents' => 1250],
            'side-salade' => ['name' => 'Side salade', 'price_cents' => 350, 'is_vegetarian' => true],

            'kidsburger' => ['name' => 'Kidsburger', 'description' => 'sla, tomaat, kaas en frites', 'price_cents' => 990],
            'pasta-pesto-kids' => ['name' => 'Pasta pesto Kids', 'description' => 'pijnboompitten, cherry tomaten, Parmezaan', 'price_cents' => 990],
            'kindermenu' => ['name' => 'Kindermenu', 'description' => 'Keuze uit kroket, frikandel of kaassoufflé (v)', 'price_cents' => 850],
            'pasta-bolognese-kids' => ['name' => 'Pasta bolognese Kids', 'description' => 'gehakt in tomatensaus, Parmezaan', 'price_cents' => 990],
            'pannenkoek' => ['name' => 'Pannenkoek', 'price_cents' => 550, 'is_new' => true],
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function screens(): array
    {
        return [
            [
                'name' => 'Lunch & snacks',
                'layout' => MenuLayout::List,
                'duration_seconds' => 20,
                'sections' => [
                    ['name' => 'Broodjes', 'items' => ['carpaccio', 'bal', 'zalm', 'kip-kerrie', 'gezond']],
                    ['name' => "Tosti's", 'items' => ['tosti-kaas', 'tosti-ham-kaas', 'panini-caprese', 'panini-kip']],
                    ['name' => 'Snacks', 'items' => ['frites', 'kroket', 'frikandel', 'kaassouffle', 'loaded-fries']],
                    [
                        'note' => "bitterballen, kaasstengels, kipsnacks, loempia's, mini-frikandellen. Ook los te bestellen!",
                        'items' => ['bittergarnituur-10', 'bittergarnituur-50'],
                    ],
                    ['name' => 'Snoep, koek & fruit', 'items' => ['snoeprepen', 'haribo', 'chips', 'muslirepen']],
                ],
            ],
            [
                'name' => 'Broodjes uitgelicht',
                'layout' => MenuLayout::Highlight,
                'duration_seconds' => 10,
                'sections' => [
                    ['items' => ['kip-kerrie', 'brie']],
                ],
            ],
            [
                'name' => 'Hoofdgerechten',
                'layout' => MenuLayout::List,
                'notice' => 'Lunch, pastamaaltijden en andere opties zijn beschikbaar voor teams, meer informatie en reserveringen via clubhuis@pinoke.nl',
                'footer' => self::ALLERGY_FOOTER,
                'duration_seconds' => 20,
                'sections' => [
                    ['name' => 'Hoofdgerechten', 'items' => ['chefs-special', 'pinoke-burger', 'vegetarische-burger', 'sate', 'pasta-pesto-kip', 'pasta-pesto-vega', 'pasta-bolognese', 'pizza']],
                    ['name' => 'Salades', 'items' => ['caesar-salade']],
                    ['name' => 'Bijgerechten', 'items' => ['side-salade', 'frites']],
                ],
            ],
            [
                'name' => 'Kindermenu',
                'layout' => MenuLayout::List,
                'title' => 'Kindermenu',
                'footer' => self::ALLERGY_FOOTER,
                'duration_seconds' => 15,
                'sections' => [
                    ['items' => ['kidsburger', 'pasta-pesto-kids', 'kindermenu', 'pasta-bolognese-kids', 'pannenkoek', 'pizza']],
                ],
            ],
            [
                'name' => 'Nieuwe broodjes',
                'layout' => MenuLayout::Highlight,
                'title' => 'Nieuwe Broodjes',
                'duration_seconds' => 10,
                'sections' => [
                    ['items' => ['bal', 'brie', 'kip-kerrie', 'zalm']],
                ],
            ],
        ];
    }
}
