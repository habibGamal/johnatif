<?php

namespace App\Filament\Pages;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Exceptions\Halt;

class TranslationsManager extends Page implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-language';
    protected static ?string $navigationLabel = 'Translations';
    protected static ?string $title = 'Translations Manager';
    protected static ?string $slug = 'translations';

    protected static string $view = 'filament.pages.translations-manager';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill([
            'en' => $this->readLocale('en'),
            'ar' => $this->readLocale('ar'),
        ]);
    }

    protected function localePath(string $lang): string
    {
        return public_path("locales/{$lang}/translation.json");
    }

    protected function readLocale(string $lang): array
    {
        $path = $this->localePath($lang);

        if (! file_exists($path)) {
            return [];
        }

        return json_decode(file_get_contents($path), true) ?? [];
    }

    // ─── Dynamic schema builder ───────────────────────────────────────────────

    /**
     * Recursively build Filament form fields from a JSON structure.
     * - string values    → TextInput (short) or Textarea (long)
     * - list arrays      → TagsInput (comma-separated items)
     * - associative arrays → Fieldset containing recursive fields
     */
    protected function buildFields(array $data, string $prefix): array
    {
        $fields = [];

        foreach ($data as $key => $value) {
            $fieldPath = "{$prefix}.{$key}";
            $label = ucwords(str_replace(['-', '_'], ' ', $key));

            if (is_string($value)) {
                if (mb_strlen($value) > 100) {
                    $fields[] = Forms\Components\Textarea::make($fieldPath)
                        ->label($label)
                        ->rows(3)
                        ->columnSpanFull();
                } else {
                    $fields[] = Forms\Components\TextInput::make($fieldPath)
                        ->label($label);
                }
            } elseif (is_array($value) && array_is_list($value)) {
                // Array of primitives (e.g. feature lists)
                $fields[] = Forms\Components\TagsInput::make($fieldPath)
                    ->label($label)
                    ->columnSpanFull();
            } elseif (is_array($value)) {
                $subFields = $this->buildFields($value, $fieldPath);

                if (! empty($subFields)) {
                    $fields[] = Forms\Components\Fieldset::make($label)
                        ->schema($subFields)
                        ->columns(2)
                        ->columnSpanFull();
                }
            }
        }

        return $fields;
    }

    /**
     * Build one language tab's schema: one collapsible Section per top-level key.
     */
    protected function buildLangSchema(string $lang, array $structure): array
    {
        $schema = [];
        $first  = true;

        foreach ($structure as $section => $sectionData) {
            if (! is_array($sectionData)) {
                // Top-level string (rare)
                $schema[] = Forms\Components\TextInput::make("{$lang}.{$section}")
                    ->label(ucwords(str_replace(['-', '_'], ' ', $section)));
                continue;
            }

            $fields = $this->buildFields($sectionData, "{$lang}.{$section}");

            if (empty($fields)) {
                continue;
            }

            $schema[] = Forms\Components\Section::make(ucwords(str_replace(['-', '_'], ' ', $section)))
                ->schema($fields)
                ->columns(2)
                ->collapsible()
                ->collapsed(! $first);

            $first = false;
        }

        return $schema;
    }

    public function form(Form $form): Form
    {
        $enStructure = $this->readLocale('en');

        return $form
            ->schema([
                Forms\Components\Tabs::make('Locales')
                    ->tabs([
                        Forms\Components\Tabs\Tab::make('English (EN)')
                            ->icon('heroicon-o-language')
                            ->schema($this->buildLangSchema('en', $enStructure)),

                        Forms\Components\Tabs\Tab::make('Arabic (AR)')
                            ->icon('heroicon-o-language')
                            ->schema($this->buildLangSchema('ar', $enStructure)),
                    ])
                    ->columnSpanFull()
                    ->persistTabInQueryString(),
            ])
            ->statePath('data');
    }

    // ─── Save ────────────────────────────────────────────────────────────────

    public function save(): void
    {
        $data = $this->form->getState();

        foreach (['en', 'ar'] as $lang) {
            $localeData = $data[$lang] ?? [];

            $path = $this->localePath($lang);
            $dir  = dirname($path);

            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }

            file_put_contents(
                $path,
                json_encode($localeData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "\n"
            );
        }

        Notification::make()
            ->title('Translations saved successfully')
            ->success()
            ->send();
    }

    protected function getFormActions(): array
    {
        return [
            Forms\Components\Actions\Action::make('save')
                ->label('Save Translations')
                ->submit('save')
                ->keyBindings(['mod+s']),
        ];
    }
}
