<?php

use App\Allergen;
use App\MenuDesign;
use App\MenuLayout;
use App\Models\MenuItem;
use App\Models\MenuScreen;
use App\Models\MenuSection;
use App\Permission;
use Flux\Flux;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

new #[Title('Menu')] class extends Component {
    /**
     * Which part of the page to show: availability or edit.
     */
    #[Url]
    public string $tab = 'availability';

    /**
     * The slug of the screen being edited.
     */
    #[Url(as: 'screen')]
    public string $screenSlug = '';

    public string $search = '';

    public bool $showItemModal = false;

    #[Locked]
    public ?int $editingItemId = null;

    public string $itemName = '';

    public string $itemDescription = '';

    public string $itemPrice = '';

    public string $itemBunPrice = '';

    public bool $itemIsVegetarian = false;

    public bool $itemIsNew = false;

    public bool $itemAllergensKnown = false;

    /** @var list<string> */
    public array $itemAllergens = [];

    /** @var list<string> */
    public array $itemSectionIds = [];

    public bool $showSectionModal = false;

    #[Locked]
    public ?int $editingSectionId = null;

    public string $sectionName = '';

    public string $sectionNote = '';

    public bool $showScreenModal = false;

    #[Locked]
    public ?int $editingScreenId = null;

    public string $screenName = '';

    public string $screenLayout = 'list';

    public string $screenTitle = '';

    public string $screenNotice = '';

    public string $screenFooter = '';

    public int $screenDuration = 15;

    public bool $screenIsInRotation = true;

    /**
     * @return Collection<int, MenuScreen>
     */
    #[Computed]
    public function screens(): Collection
    {
        return MenuScreen::with('sections.items')->orderBy('position')->orderBy('id')->get();
    }

    #[Computed]
    public function screen(): ?MenuScreen
    {
        return $this->screens->firstWhere('slug', $this->screenSlug) ?? $this->screens->first();
    }

    /**
     * @return Collection<int, MenuItem>
     */
    #[Computed]
    public function unavailableItems(): Collection
    {
        return MenuItem::where('is_available', false)->orderBy('name')->get();
    }

    /**
     * Every item once, under the first section it is listed in.
     *
     * @return list<array{id: int, name: string, items: \Illuminate\Support\Collection<int, MenuItem>}>
     */
    #[Computed]
    public function availabilityGroups(): array
    {
        $seen = [];
        $groups = [];
        $search = mb_strtolower(trim($this->search));

        foreach ($this->screens as $screen) {
            foreach ($screen->sections as $section) {
                $items = $section->items->reject(function (MenuItem $item) use (&$seen, $search): bool {
                    $isSeen = isset($seen[$item->id]);
                    $seen[$item->id] = true;

                    return $isSeen || ($search !== '' && !str_contains(mb_strtolower($item->name . ' ' . $item->description), $search));
                });

                if ($items->isNotEmpty()) {
                    $groups[] = ['id' => $section->id, 'name' => $section->name ?? $screen->name, 'items' => $items];
                }
            }
        }

        return $groups;
    }

    public function toggleAvailability(int $itemId): void
    {
        $item = MenuItem::findOrFail($itemId);
        $item->update(['is_available' => !$item->is_available]);

        $this->refreshMenu();
    }

    public function makeAllAvailable(): void
    {
        MenuItem::where('is_available', false)->update(['is_available' => true]);

        $this->refreshMenu();
    }

    public function applyDesign(string $design): void
    {
        Gate::authorize(Permission::EditMenu);

        MenuScreen::query()->update(['design' => MenuDesign::from($design)]);

        $this->refreshMenu();
        Flux::toast(__('The design is changed on all menu screens.'), variant: 'success');
    }

    public function createItem(int $sectionId): void
    {
        Gate::authorize(Permission::EditMenu);

        $this->resetValidation();
        $this->reset('editingItemId', 'itemName', 'itemDescription', 'itemPrice', 'itemBunPrice', 'itemIsVegetarian', 'itemIsNew', 'itemAllergensKnown', 'itemAllergens');
        $this->itemSectionIds = [(string) $sectionId];
        $this->showItemModal = true;
    }

    public function editItem(int $itemId): void
    {
        Gate::authorize(Permission::EditMenu);

        $item = MenuItem::with('sections')->findOrFail($itemId);

        $this->resetValidation();
        $this->editingItemId = $item->id;
        $this->itemName = $item->name;
        $this->itemDescription = $item->description ?? '';
        $this->itemPrice = $this->priceForInput($item->price_cents);
        $this->itemBunPrice = $this->priceForInput($item->bun_price_cents);
        $this->itemIsVegetarian = $item->is_vegetarian;
        $this->itemIsNew = $item->is_new;
        $this->itemAllergensKnown = $item->allergens !== null;
        $this->itemAllergens = $item->allergens?->map(fn(Allergen $allergen): string => $allergen->value)->all() ?? [];
        $this->itemSectionIds = $item->sections->map(fn(MenuSection $section): string => (string) $section->id)->all();
        $this->showItemModal = true;
    }

    public function saveItem(): void
    {
        Gate::authorize(Permission::EditMenu);

        $price = ['nullable', 'string', 'regex:/^\d{1,4}([.,]\d{1,2})?$/'];

        $this->validate([
            'itemName' => ['required', 'string', 'max:100'],
            'itemDescription' => ['nullable', 'string', 'max:255'],
            'itemPrice' => $price,
            'itemBunPrice' => $price,
            'itemIsVegetarian' => ['boolean'],
            'itemIsNew' => ['boolean'],
            'itemAllergensKnown' => ['boolean'],
            'itemAllergens' => ['array'],
            'itemAllergens.*' => [Rule::enum(Allergen::class)],
            'itemSectionIds' => ['required', 'array'],
            'itemSectionIds.*' => [Rule::exists(MenuSection::class, 'id')],
        ], [
            'itemPrice.regex' => __('Enter a price like 5,60.'),
            'itemBunPrice.regex' => __('Enter a price like 5,60.'),
            'itemSectionIds.required' => __('Choose at least one place on the menu.'),
        ]);

        DB::transaction(function (): void {
            $item = MenuItem::updateOrCreate(['id' => $this->editingItemId], [
                'name' => trim($this->itemName),
                'description' => $this->nullWhenBlank($this->itemDescription),
                'price_cents' => $this->priceInCents($this->itemPrice),
                'bun_price_cents' => $this->priceInCents($this->itemBunPrice),
                'is_vegetarian' => $this->itemIsVegetarian,
                'is_new' => $this->itemIsNew,
                'allergens' => $this->itemAllergensKnown ? array_values(array_filter(Allergen::cases(), fn(Allergen $allergen): bool => in_array($allergen->value, $this->itemAllergens, true))) : null,
            ]);

            $sectionIds = array_map(intval(...), $this->itemSectionIds);
            $currentIds = $item->sections()->pluck('menu_sections.id')->all();

            $item->sections()->detach(array_diff($currentIds, $sectionIds));
            MenuSection::findMany(array_diff($sectionIds, $currentIds))->each->appendItem($item);
        });

        $this->showItemModal = false;
        $this->refreshMenu();
        Flux::toast(__('Dish saved.'), variant: 'success');
    }

    public function deleteItem(): void
    {
        Gate::authorize(Permission::EditMenu);

        MenuItem::findOrFail($this->editingItemId)->delete();

        $this->showItemModal = false;
        $this->refreshMenu();
    }

    public function sortItem(int $itemId, int $position, int $sectionId): void
    {
        Gate::authorize(Permission::EditMenu);

        $section = MenuSection::findOrFail($sectionId);
        $itemIds = $section->items()->pluck('menu_items.id')->reject(fn(int $id): bool => $id === $itemId)->values()->all();
        array_splice($itemIds, $position, 0, [$itemId]);

        DB::transaction(function () use ($section, $itemIds): void {
            foreach ($itemIds as $index => $id) {
                $section->items()->updateExistingPivot($id, ['position' => $index]);
            }
        });

        $this->refreshMenu();
    }

    public function createSection(): void
    {
        Gate::authorize(Permission::EditMenu);

        $this->resetValidation();
        $this->reset('editingSectionId', 'sectionName', 'sectionNote');
        $this->showSectionModal = true;
    }

    public function editSection(int $sectionId): void
    {
        Gate::authorize(Permission::EditMenu);

        $section = MenuSection::findOrFail($sectionId);

        $this->resetValidation();
        $this->editingSectionId = $section->id;
        $this->sectionName = $section->name ?? '';
        $this->sectionNote = $section->note ?? '';
        $this->showSectionModal = true;
    }

    public function saveSection(): void
    {
        Gate::authorize(Permission::EditMenu);

        $this->validate([
            'sectionName' => ['nullable', 'string', 'max:100'],
            'sectionNote' => ['nullable', 'string', 'max:255'],
        ]);

        $attributes = [
            'name' => $this->nullWhenBlank($this->sectionName),
            'note' => $this->nullWhenBlank($this->sectionNote),
        ];

        if ($this->editingSectionId !== null) {
            MenuSection::findOrFail($this->editingSectionId)->update($attributes);
        } else {
            $sections = MenuScreen::findOrFail($this->screen?->id)->sections();
            $sections->create([...$attributes, 'position' => ($sections->max('position') ?? -1) + 1]);
        }

        $this->showSectionModal = false;
        $this->refreshMenu();
    }

    /**
     * Only an empty section can be deleted, so dishes are never lost along with it.
     */
    public function deleteSection(): void
    {
        Gate::authorize(Permission::EditMenu);

        $section = MenuSection::withCount('items')->findOrFail($this->editingSectionId);

        if ($section->items_count > 0) {
            $this->addError('sectionName', __('Move or delete the dishes in this section first.'));

            return;
        }

        $section->delete();
        $this->showSectionModal = false;
        $this->refreshMenu();
    }

    public function moveSection(int $sectionId, int $direction): void
    {
        Gate::authorize(Permission::EditMenu);

        $section = MenuSection::findOrFail($sectionId);

        $this->move($section->screen->sections()->get(), $sectionId, $direction);
    }

    public function createScreen(): void
    {
        Gate::authorize(Permission::EditMenu);

        $this->resetValidation();
        $this->reset('editingScreenId', 'screenName', 'screenLayout', 'screenTitle', 'screenNotice', 'screenFooter', 'screenDuration', 'screenIsInRotation');
        $this->showScreenModal = true;
    }

    public function editScreen(): void
    {
        Gate::authorize(Permission::EditMenu);

        $screen = MenuScreen::findOrFail($this->screen?->id);

        $this->resetValidation();
        $this->editingScreenId = $screen->id;
        $this->screenName = $screen->name;
        $this->screenLayout = $screen->layout->value;
        $this->screenTitle = $screen->title ?? '';
        $this->screenNotice = $screen->notice ?? '';
        $this->screenFooter = $screen->footer ?? '';
        $this->screenDuration = $screen->duration_seconds;
        $this->screenIsInRotation = $screen->is_in_rotation;
        $this->showScreenModal = true;
    }

    public function saveScreen(): void
    {
        Gate::authorize(Permission::EditMenu);

        $this->validate([
            'screenName' => ['required', 'string', 'max:50'],
            'screenLayout' => ['required', Rule::enum(MenuLayout::class)],
            'screenTitle' => ['nullable', 'string', 'max:100'],
            'screenNotice' => ['nullable', 'string', 'max:255'],
            'screenFooter' => ['nullable', 'string', 'max:255'],
            'screenDuration' => ['required', 'integer', 'between:5,300'],
            'screenIsInRotation' => ['boolean'],
        ]);

        $attributes = [
            'name' => trim($this->screenName),
            'layout' => $this->screenLayout,
            'title' => $this->nullWhenBlank($this->screenTitle),
            'notice' => $this->nullWhenBlank($this->screenNotice),
            'footer' => $this->nullWhenBlank($this->screenFooter),
            'duration_seconds' => $this->screenDuration,
            'is_in_rotation' => $this->screenIsInRotation,
        ];

        if ($this->editingScreenId !== null) {
            MenuScreen::findOrFail($this->editingScreenId)->update($attributes);
        } else {
            $screen = MenuScreen::create([
                ...$attributes,
                'design' => $this->screen?->design ?? MenuDesign::Classic,
                'position' => (MenuScreen::max('position') ?? -1) + 1,
            ]);
            $screen->sections()->create();
            $this->screenSlug = $screen->slug;
        }

        $this->showScreenModal = false;
        $this->refreshMenu();
        Flux::toast(__('Screen saved.'), variant: 'success');
    }

    public function moveScreen(int $direction): void
    {
        Gate::authorize(Permission::EditMenu);

        if ($this->screen !== null) {
            $this->move($this->screens, $this->screen->id, $direction);
        }
    }

    /**
     * Delete the screen. Dishes that are on no other screen are deleted with it.
     */
    public function deleteScreen(): void
    {
        Gate::authorize(Permission::EditMenu);

        DB::transaction(function (): void {
            MenuScreen::findOrFail($this->editingScreenId)->delete();
            MenuItem::doesntHave('sections')->delete();
        });

        $this->screenSlug = '';
        $this->showScreenModal = false;
        $this->refreshMenu();
    }

    /**
     * @param  Collection<int, MenuScreen>|Collection<int, MenuSection>  $models
     */
    private function move(Collection $models, int $id, int $direction): void
    {
        $ordered = $models->values()->all();
        $from = $models->values()->search(fn(MenuScreen|MenuSection $model): bool => $model->id === $id);
        $to = $from + ($direction < 0 ? -1 : 1);

        if (!isset($ordered[$to])) {
            return;
        }

        [$ordered[$from], $ordered[$to]] = [$ordered[$to], $ordered[$from]];

        DB::transaction(function () use ($ordered): void {
            foreach ($ordered as $position => $model) {
                $model->update(['position' => $position]);
            }
        });

        $this->refreshMenu();
    }

    private function refreshMenu(): void
    {
        unset($this->screens, $this->screen, $this->unavailableItems, $this->availabilityGroups);
        $this->dispatch('menu-changed');
    }

    private function nullWhenBlank(string $value): ?string
    {
        return trim($value) === '' ? null : trim($value);
    }

    private function priceInCents(string $price): ?int
    {
        return trim($price) === '' ? null : (int) round((float) str_replace(',', '.', $price) * 100);
    }

    private function priceForInput(?int $cents): string
    {
        return $cents === null ? '' : number_format($cents / 100, 2, ',', '');
    }
};
?>

<div class="flex flex-col gap-6">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <flux:heading size="xl" level="1">{{ __('Menu') }}</flux:heading>
            <flux:subheading size="lg">{{ __('What guests see on the menu screens') }}</flux:subheading>
        </div>
        @can(Permission::EditMenu)
            <flux:radio.group wire:model.live="tab" variant="segmented">
                <flux:radio value="availability" icon="check-circle">{{ __('Availability') }}</flux:radio>
                <flux:radio value="edit" icon="pencil-square">{{ __('Edit menu') }}</flux:radio>
            </flux:radio.group>
        @endcan
    </div>

    <flux:separator variant="subtle" />

    @if ($tab !== 'edit' || auth()->user()->cannot(Permission::EditMenu))
        <div class="flex flex-col gap-6" data-test="availability">
            <flux:input wire:model.live.debounce.200ms="search" icon="magnifying-glass" clearable :placeholder="__('Search a dish')" />

            <flux:text>{{ __('Tap a dish that has run out. It disappears from every menu screen within 15 seconds.') }}</flux:text>

            @forelse ($this->availabilityGroups as $group)
                <section wire:key="group-{{ $group['id'] }}" class="flex flex-col gap-3">
                    <flux:heading size="lg">{{ $group['name'] }}</flux:heading>
                    <div class="grid grid-cols-2 gap-3 md:grid-cols-3 xl:grid-cols-4">
                        @foreach ($group['items'] as $item)
                            <button type="button" wire:key="availability-{{ $item->id }}"
                                wire:click="toggleAvailability({{ $item->id }})" aria-pressed="{{ $item->is_available ? 'true' : 'false' }}"
                                @class([
                                    'flex min-h-20 cursor-pointer flex-col justify-between gap-2 rounded-xl border p-3 text-start transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 data-loading:opacity-50',
                                    'border-zinc-200 bg-white hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900 dark:hover:bg-zinc-700' => $item->is_available,
                                    'border-red-300 bg-red-50 dark:border-red-800 dark:bg-red-950' => !$item->is_available,
                                ])>
                                <span @class(['font-medium', 'text-red-800 line-through dark:text-red-200' => !$item->is_available])>{{ $item->name }}</span>
                                <span class="flex items-center gap-1.5 text-sm">
                                    @if ($item->is_available)
                                        <flux:icon.check-circle variant="mini" class="text-green-600 dark:text-green-500" />
                                        {{ __('On the menu') }}
                                    @else
                                        <flux:icon.x-circle variant="mini" class="text-red-600 dark:text-red-400" />
                                        {{ __('Off the menu') }}
                                    @endif
                                </span>
                            </button>
                        @endforeach
                    </div>
                </section>
            @empty
                <flux:text>{{ $search === '' ? __('There are no dishes on the menu yet.') : __('No dish found.') }}</flux:text>
            @endforelse

            {{-- Below the dishes, so the buttons never move under someone's finger. --}}
            @if ($this->unavailableItems->isNotEmpty())
                <div class="sticky bottom-4 z-10 rounded-xl bg-white shadow-lg dark:bg-zinc-800">
                    <flux:callout color="red" icon="eye-slash">
                        <flux:callout.heading>
                            {{ trans_choice(':count dish is off the menu|:count dishes are off the menu', $this->unavailableItems->count()) }}
                        </flux:callout.heading>
                        <flux:callout.text>
                            <div class="flex flex-wrap gap-2">
                                @foreach ($this->unavailableItems as $item)
                                    <flux:button wire:key="unavailable-{{ $item->id }}" icon="arrow-uturn-left"
                                        wire:click="toggleAvailability({{ $item->id }})">{{ $item->name }}</flux:button>
                                @endforeach
                            </div>
                        </flux:callout.text>
                        @if ($this->unavailableItems->count() > 1)
                            <x-slot name="actions">
                                <flux:button variant="primary" wire:click="makeAllAvailable">{{ __('Put everything back') }}</flux:button>
                            </x-slot>
                        @endif
                    </flux:callout>
                </div>
            @endif
        </div>
    @else
        <div class="grid items-start gap-6 xl:grid-cols-[minmax(0,1fr)_20rem]" data-test="edit-menu">
            <div class="flex min-w-0 flex-col gap-6">
                <div class="flex flex-wrap items-center gap-2">
                    @foreach ($this->screens as $menuScreen)
                        <flux:button wire:key="screen-{{ $menuScreen->id }}" size="sm"
                            :variant="$menuScreen->is($this->screen) ? 'primary' : 'outline'"
                            :icon:trailing="$menuScreen->is_in_rotation ? null : 'eye-slash'"
                            wire:click="$set('screenSlug', '{{ $menuScreen->slug }}')">{{ $menuScreen->name }}</flux:button>
                    @endforeach
                    <flux:button size="sm" variant="ghost" icon="plus" wire:click="createScreen">{{ __('New screen') }}</flux:button>
                </div>

                @if ($this->screen)
                    <div class="flex flex-wrap items-center gap-2">
                        <flux:heading size="lg">{{ $this->screen->name }}</flux:heading>
                        <flux:spacer />
                        <flux:button size="sm" icon="arrow-left" wire:click="moveScreen(-1)" :aria-label="__('Show earlier')" />
                        <flux:button size="sm" icon="arrow-right" wire:click="moveScreen(1)" :aria-label="__('Show later')" />
                        <flux:button size="sm" icon="cog-6-tooth" wire:click="editScreen">{{ __('Screen settings') }}</flux:button>
                    </div>

                    @foreach ($this->screen->sections as $section)
                        <flux:card wire:key="section-{{ $section->id }}" class="flex flex-col gap-3">
                            <div class="flex items-center gap-2">
                                <flux:heading>{{ $section->name ?? __('Without heading') }}</flux:heading>
                                <flux:spacer />
                                <flux:button size="sm" variant="ghost" icon="chevron-up" wire:click="moveSection({{ $section->id }}, -1)" :disabled="$loop->first" :aria-label="__('Move up')" />
                                <flux:button size="sm" variant="ghost" icon="chevron-down" wire:click="moveSection({{ $section->id }}, 1)" :disabled="$loop->last" :aria-label="__('Move down')" />
                                <flux:button size="sm" variant="ghost" icon="pencil-square" wire:click="editSection({{ $section->id }})" :aria-label="__('Edit section')" />
                            </div>

                            <div wire:sort="sortItem" wire:sort:group-id="{{ $section->id }}" class="flex flex-col divide-y divide-zinc-200 dark:divide-zinc-700">
                                @foreach ($section->items as $item)
                                    <div wire:key="section-{{ $section->id }}-item-{{ $item->id }}" wire:sort:item="{{ $item->id }}" class="flex items-center gap-3 py-2">
                                        <div wire:sort:handle class="cursor-grab touch-none p-1 text-zinc-400" title="{{ __('Drag to reorder') }}">
                                            <flux:icon.bars-2 variant="mini" />
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <div class="flex flex-wrap items-center gap-2">
                                                <flux:text variant="strong" @class(['line-through' => !$item->is_available])>{{ $item->name }}</flux:text>
                                                @if ($item->is_new)
                                                    <flux:badge size="sm" color="amber">{{ __('New') }}</flux:badge>
                                                @endif
                                                @if ($item->is_vegetarian)
                                                    <flux:badge size="sm" color="green">{{ __('Vegetarian') }}</flux:badge>
                                                @endif
                                                @if ($item->allergens === null)
                                                    <flux:badge size="sm" color="zinc">{{ __('Allergens not filled in') }}</flux:badge>
                                                @endif
                                                @if (!$item->is_available)
                                                    <flux:badge size="sm" color="red">{{ __('Off the menu') }}</flux:badge>
                                                @endif
                                            </div>
                                            @if ($item->description)
                                                <flux:text size="sm">{{ $item->description }}</flux:text>
                                            @endif
                                        </div>
                                        <flux:text class="text-end tabular-nums">
                                            {{ $item->formattedPrice() }}
                                            @if ($item->bun_price_cents !== null)
                                                <div class="text-xs">{{ __('on a bun') }} {{ $item->formattedBunPrice() }}</div>
                                            @endif
                                        </flux:text>
                                        <flux:button size="sm" variant="ghost" icon="pencil-square" wire:click="editItem({{ $item->id }})" :aria-label="__('Edit') . ' ' . $item->name" />
                                    </div>
                                @endforeach
                            </div>

                            @if ($section->note)
                                <flux:text size="sm" class="italic">{{ $section->note }}</flux:text>
                            @endif

                            <div>
                                <flux:button size="sm" icon="plus" wire:click="createItem({{ $section->id }})">{{ __('Add dish') }}</flux:button>
                            </div>
                        </flux:card>
                    @endforeach

                    <div>
                        <flux:button icon="plus" variant="ghost" wire:click="createSection">{{ __('Add section') }}</flux:button>
                    </div>
                @endif
            </div>

            @if ($this->screen)
                <div class="flex flex-col gap-4 xl:sticky xl:top-6">
                    <flux:heading>{{ __('Preview') }}</flux:heading>
                    <div wire:ignore wire:key="preview-{{ $this->screen->id }}" x-data
                        x-on:menu-changed.window="$refs.preview.contentWindow.location.reload()">
                        <iframe x-ref="preview" src="{{ route('menu.show', $this->screen->slug) }}" title="{{ __('Preview') }}"
                            class="aspect-[9/16] w-full max-w-80 rounded-lg border border-zinc-200 dark:border-zinc-700"></iframe>
                    </div>

                    <flux:field>
                        <flux:label>{{ __('Design of all screens') }}</flux:label>
                        <div class="flex flex-wrap gap-2">
                            @foreach (MenuDesign::cases() as $design)
                                <flux:button wire:key="design-{{ $design->value }}" size="sm"
                                    :variant="$this->screen->design === $design ? 'primary' : 'outline'"
                                    wire:click="applyDesign('{{ $design->value }}')">{{ $design->label() }}</flux:button>
                            @endforeach
                        </div>
                    </flux:field>

                    <flux:input readonly copyable :label="__('Yodeck address: all screens in turn')" :value="route('menu.index')" />
                    <flux:input readonly copyable wire:key="url-{{ $this->screen->id }}" :label="__('Yodeck address: only this screen')" :value="route('menu.show', $this->screen->slug)" />
                </div>
            @endif
        </div>
    @endif

    @can(Permission::EditMenu)
        <flux:modal wire:model.self="showItemModal" flyout class="md:w-120">
            <form wire:submit="saveItem" class="flex flex-col gap-5">
                <flux:heading size="lg">{{ $editingItemId ? __('Edit dish') : __('Add dish') }}</flux:heading>
                <flux:input wire:model="itemName" :label="__('Name')" maxlength="100" />
                <flux:input wire:model="itemDescription" :label="__('Description')" maxlength="255" />
                <div class="grid grid-cols-2 gap-4">
                    <flux:input wire:model="itemPrice" :label="__('Price')" icon="currency-euro" inputmode="decimal" placeholder="5,60" />
                    <flux:input wire:model="itemBunPrice" :label="__('Price on a bun')" icon="currency-euro" inputmode="decimal" />
                </div>
                <flux:switch wire:model="itemIsVegetarian" :label="__('Vegetarian')" align="left" />
                <flux:switch wire:model="itemIsNew" :label="__('New')" align="left" />

                <flux:switch wire:model="itemAllergensKnown" :label="__('Allergens checked')"
                    :description="__('Only switch this on when the list below is complete. Until then the screen says to ask about allergens.')" align="left" />
                <div x-show="$wire.itemAllergensKnown" x-cloak>
                    <flux:checkbox.group wire:model="itemAllergens" :label="__('Contains')">
                        <div class="grid grid-cols-2 gap-x-4 gap-y-2">
                            @foreach (Allergen::cases() as $allergen)
                                <flux:checkbox wire:key="allergen-{{ $allergen->value }}" value="{{ $allergen->value }}" :label="$allergen->label()" />
                            @endforeach
                        </div>
                    </flux:checkbox.group>
                </div>

                <flux:checkbox.group wire:model="itemSectionIds" :label="__('Shown in')">
                    @foreach ($this->screens as $menuScreen)
                        @foreach ($menuScreen->sections as $section)
                            <flux:checkbox wire:key="shown-in-{{ $section->id }}" value="{{ $section->id }}"
                                :label="$menuScreen->name . ($section->name && $section->name !== $menuScreen->name ? ' – ' . $section->name : ($menuScreen->sections->count() > 1 && !$section->name ? ' – ' . __('Without heading') : ''))" />
                        @endforeach
                    @endforeach
                </flux:checkbox.group>

                <div class="flex gap-2">
                    @if ($editingItemId)
                        <flux:button variant="danger" icon="trash" wire:click="deleteItem"
                            wire:confirm="{{ __('Delete this dish from every screen? If it has only run out, take it off the menu instead.') }}">{{ __('Delete') }}</flux:button>
                    @endif
                    <flux:spacer />
                    <flux:button type="submit" variant="primary">{{ __('Save') }}</flux:button>
                </div>
            </form>
        </flux:modal>

        <flux:modal wire:model.self="showSectionModal" class="md:w-120">
            <form wire:submit="saveSection" class="flex flex-col gap-5">
                <flux:heading size="lg">{{ $editingSectionId ? __('Edit section') : __('Add section') }}</flux:heading>
                <flux:input wire:model="sectionName" :label="__('Heading')" :description="__('Leave empty to show the dishes without a heading.')" />
                <flux:input wire:model="sectionNote" :label="__('Text below the dishes')" />
                <div class="flex gap-2">
                    @if ($editingSectionId)
                        <flux:button variant="danger" icon="trash" wire:click="deleteSection">{{ __('Delete') }}</flux:button>
                    @endif
                    <flux:spacer />
                    <flux:button type="submit" variant="primary">{{ __('Save') }}</flux:button>
                </div>
            </form>
        </flux:modal>

        <flux:modal wire:model.self="showScreenModal" flyout class="md:w-120">
            <form wire:submit="saveScreen" class="flex flex-col gap-5">
                <flux:heading size="lg">{{ $editingScreenId ? __('Screen settings') : __('New screen') }}</flux:heading>
                <flux:input wire:model="screenName" :label="__('Name')" :description="__('Only used on this page.')" />
                <flux:radio.group wire:model="screenLayout" :label="__('Layout')">
                    <flux:radio value="list" :label="__('List')" :description="__('Dishes with the price on the right')" />
                    <flux:radio value="highlight" :label="__('Highlight')" :description="__('A few dishes in large text')" />
                </flux:radio.group>
                <flux:input wire:model="screenTitle" :label="__('Large title')" />
                <flux:textarea wire:model="screenNotice" :label="__('Bold text at the bottom')" rows="3" />
                <flux:input wire:model="screenFooter" :label="__('Small text at the bottom')" />
                <flux:switch wire:model="screenIsInRotation" :label="__('Show in turn with the other screens')" align="left" />
                <flux:input wire:model="screenDuration" type="number" min="5" max="300" :label="__('Seconds on screen')" />
                <div class="flex gap-2">
                    @if ($editingScreenId)
                        <flux:button variant="danger" icon="trash" wire:click="deleteScreen"
                            wire:confirm="{{ __('Delete this screen? Dishes that are on no other screen are deleted too.') }}">{{ __('Delete') }}</flux:button>
                    @endif
                    <flux:spacer />
                    <flux:button type="submit" variant="primary">{{ __('Save') }}</flux:button>
                </div>
            </form>
        </flux:modal>
    @endcan
</div>
