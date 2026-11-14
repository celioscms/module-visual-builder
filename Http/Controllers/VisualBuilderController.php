<?php

namespace Modules\VisualBuilder\Http\Controllers;

use Celios\Core\Models\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Inertia\Inertia;
use Inertia\Response;

class VisualBuilderController extends Controller
{
    protected function authorizeAccess(): void
    {
        $user = auth()->user();

        if ($user && method_exists($user, 'hasRole') && ($user->hasRole('super_admin') || $user->hasRole('super-admin'))) {
            return;
        }

        if (! \Celios\Core\Services\ModuleManager::isEnabled('visual_builder')) {
            abort(403, 'Visual Builder module is currently disabled.');
        }
    }

    public function edit(Page $page): Response
    {
        $this->authorizeAccess();

        $locales = config('locales.available', [
            'sr' => 'Srpski',
            'en' => 'English',
            'it' => 'Italiano',
        ]);

        $defaultLocale = config('locales.default', 'sr');

        // Extract draft content or fallback to published content
        $initialBlocks = $page->draft_content ?? $page->content ?? [];
        if (! is_array($initialBlocks)) {
            $initialBlocks = [];
        }

        $availableBlockDefinitions = $this->getBlockCatalog();

        return Inertia::render('VisualBuilder/Index', [
            'page' => [
                'id' => $page->id,
                'title' => $page->getTranslations('title'),
                'slug' => $page->getTranslations('slug'),
                'type' => $page->type?->value ?? 'standard',
                'is_visible' => (bool) $page->is_visible,
                'has_draft' => ! empty($page->draft_content),
                'updated_at' => $page->updated_at?->toISOString(),
            ],
            'initialBlocks' => $initialBlocks,
            'blockCatalog' => $availableBlockDefinitions,
            'locales' => $locales,
            'defaultLocale' => $defaultLocale,
            'viewports' => config('visual_builder.viewports', [
                'desktop' => ['name' => 'Desktop', 'width' => '100%', 'icon' => 'desktop_windows'],
                'tablet' => ['name' => 'Tablet', 'width' => '768px', 'icon' => 'tablet_mac'],
                'mobile' => ['name' => 'Mobile', 'width' => '390px', 'icon' => 'smartphone'],
            ]),
            'backUrl' => url("/admin/pages/{$page->id}/edit"),
            'publicUrl' => $page->getUrl($defaultLocale),
        ]);
    }

    public function saveDraft(Request $request, Page $page): JsonResponse
    {
        $this->authorizeAccess();

        $validated = $request->validate([
            'blocks' => 'present|array',
            'note' => 'nullable|string|max:255',
        ]);

        $page->update([
            'draft_content' => $validated['blocks'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Draft saved successfully.',
            'updated_at' => $page->fresh()->updated_at?->toISOString(),
        ]);
    }

    public function publish(Request $request, Page $page): JsonResponse
    {
        $this->authorizeAccess();

        $validated = $request->validate([
            'blocks' => 'nullable|array',
            'note' => 'nullable|string|max:255',
        ]);

        if (isset($validated['blocks'])) {
            $page->draft_content = $validated['blocks'];
            $page->save();
        }

        $published = $page->publish(
            userId: auth()->id(),
            note: $validated['note'] ?? 'Published from Visual Page Designer'
        );

        return response()->json([
            'success' => $published,
            'message' => $published ? 'Page successfully published!' : 'No draft content to publish.',
            'public_url' => $page->getUrl(app()->getLocale()),
        ]);
    }

    protected function getBlockCatalog(): array
    {
        return [
            [
                'type' => 'hero_section',
                'name' => 'Hero Banner',
                'category' => 'Heroes & Headers',
                'icon' => 'sparkles',
                'description' => 'Prominent hero section with title, subtitle, CTA button, and background.',
                'default_data' => [
                    'badge_text' => ['sr' => 'Novo • Celios CMS', 'en' => 'New • Celios CMS', 'it' => 'Nuovo • Celios CMS'],
                    'heading' => ['sr' => 'Moderna i brza web iskustva', 'en' => 'Modern and fast web experiences', 'it' => 'Esperienze web moderne e veloci'],
                    'highlighted_text' => ['sr' => 'bez kompromisa', 'en' => 'without compromise', 'it' => 'senza compromessi'],
                    'subtitle' => ['sr' => 'Izgradite vrhunske stranice u realnom vremenu uz modularne blokove.', 'en' => 'Build high-performance pages in real time with modular blocks.', 'it' => 'Costruisci pagine ad alte prestazioni in tempo reale.'],
                    'button_text' => ['sr' => 'Započni Sada', 'en' => 'Get Started', 'it' => 'Inizia Ora'],
                    'button_url' => '#',
                ],
            ],
            [
                'type' => 'text_block',
                'name' => 'Rich Text & Article',
                'category' => 'Content & Typography',
                'icon' => 'article',
                'description' => 'Formatted typography section for editorial and descriptive text.',
                'default_data' => [
                    'body' => [
                        'sr' => '<h2>Uvod u platformu</h2><p>Ovde možete uneti formatiran tekst sa naslovima, listama i linkovima.</p>',
                        'en' => '<h2>Introduction</h2><p>Here you can enter rich editorial text with headings, lists, and links.</p>',
                        'it' => '<h2>Introduzione</h2><p>Qui puoi inserire testo formattato con titoli, elenchi e collegamenti.</p>',
                    ],
                ],
            ],
            [
                'type' => 'features_cards',
                'name' => 'Features Grid Cards',
                'category' => 'Cards & Features',
                'icon' => 'grid_view',
                'description' => 'Grid of feature cards with icons, titles, descriptions, and checklists.',
                'default_data' => [
                    'section_tag' => ['sr' => 'Mogućnosti', 'en' => 'Features', 'it' => 'Funzionalità'],
                    'section_title' => ['sr' => 'Ključne Prednosti Platforme', 'en' => 'Key Platform Benefits', 'it' => 'Vantaggi Chiave'],
                    'section_desc' => ['sr' => 'Sve što vam je potrebno za stabilno poslovanje.', 'en' => 'Everything you need for a stable workflow.', 'it' => 'Tutto ciò di cui hai bisogno.'],
                    'cards' => [
                        [
                            'icon' => 'speed',
                            'title' => ['sr' => 'Maksimalna Brzina', 'en' => 'Ultimate Speed', 'it' => 'Massima Velocità'],
                            'description' => ['sr' => 'Optimizovano za 100/100 Core Web Vitals.', 'en' => 'Optimized for 100/100 Core Web Vitals.', 'it' => 'Ottimizzato per Core Web Vitals.'],
                            'checklist' => ['sr' => "0.2s prelaz stranica\nRedis keširanje", 'en' => "0.2s page transitions\nRedis caching", 'it' => "Transizioni veloci\nCache Redis"],
                        ],
                        [
                            'icon' => 'translate',
                            'title' => ['sr' => 'Izvorna Višejezičnost', 'en' => 'Native Multilingual', 'it' => 'Multilingue Nativo'],
                            'description' => ['sr' => 'Kompletna lokalizacija svakog fragmenta i URL-a.', 'en' => 'Full localization of every block and slug.', 'it' => 'Localizzazione completa di ogni blocco.'],
                            'checklist' => ['sr' => "Automatski Hreflang\nSEO optimizovano", 'en' => "Automatic Hreflang\nSEO optimized", 'it' => "Hreflang automatico\nOttimizzato SEO"],
                        ],
                        [
                            'icon' => 'security',
                            'title' => ['sr' => 'Sigurnost i Kontrola', 'en' => 'Security & Control', 'it' => 'Sicurezza e Controllo'],
                            'description' => ['sr' => 'Modularni pristup sa striktnim pravima pristupa.', 'en' => 'Modular architecture with role-based access control.', 'it' => 'Architettura modulare con controllo accessi.'],
                            'checklist' => ['sr' => "Automatski backup\nAudit logovi", 'en' => "Automated backups\nAudit logs", 'it' => "Backup automatici\nRegistro attività"],
                        ],
                    ],
                ],
            ],
            [
                'type' => 'faq_block',
                'name' => 'FAQ Accordion',
                'category' => 'FAQ & Engagement',
                'icon' => 'help',
                'description' => 'Interactive accordion for frequently asked questions with auto JSON-LD schema.',
                'default_data' => [
                    'section_tag' => ['sr' => 'FAQ', 'en' => 'FAQ', 'it' => 'FAQ'],
                    'heading' => ['sr' => 'Često Postavljana Pitanja', 'en' => 'Frequently Asked Questions', 'it' => 'Domande Frequenti'],
                    'subtitle' => ['sr' => 'Pronađite brze odgovore na najčešća pitanja.', 'en' => 'Find quick answers to common questions.', 'it' => 'Trova risposte rapide alle domande più frequenti.'],
                    'items' => [
                        [
                            'question' => ['sr' => 'Kako funkcioniše vizuelni graditelj?', 'en' => 'How does the visual builder work?', 'it' => 'Come funziona il costruttore visivo?'],
                            'answer' => ['sr' => 'Jednostavno prevucite željene blokove na radnu površinu i uredite sadržaj u realnom vremenu.', 'en' => 'Simply drag blocks onto the canvas and edit content in real time.', 'it' => 'Basta trascinare i blocchi sulla tela e modificare i contenuti in tempo reale.'],
                        ],
                        [
                            'question' => ['sr' => 'Da li su promene odmah vidljive posetiocima?', 'en' => 'Are changes immediately live?', 'it' => 'Le modifiche sono immediatamente visibili?'],
                            'answer' => ['sr' => 'Ne, sve promene se čuvaju kao Draft (nacrt) dok ne kliknete na dugme Objavi.', 'en' => 'No, all changes are saved as Draft until you click Publish.', 'it' => 'No, tutte le modifiche vengono salvate come bozza finché non fai clic su Pubblica.'],
                        ],
                    ],
                ],
            ],
            [
                'type' => 'cta_block',
                'name' => 'Call to Action Banner',
                'category' => 'Marketing & Conversion',
                'icon' => 'campaign',
                'description' => 'High-conversion banner with call-to-action button and reassurance badges.',
                'default_data' => [
                    'status_pill' => ['sr' => 'Spremni za lansiranje?', 'en' => 'Ready to launch?', 'it' => 'Pronto per il lancio?'],
                    'heading' => ['sr' => 'Započnite izgradnju vašeg sledećeg projekta', 'en' => 'Start building your next project today', 'it' => 'Inizia a costruire il tuo prossimo progetto'],
                    'text' => ['sr' => 'Pridružite se platformi i iskusite novu dimenziju upravljanja sadržajem.', 'en' => 'Join the platform and experience modern content management.', 'it' => 'Unisciti alla piattaforma e sperimenta la gestione moderna dei contenuti.'],
                    'button_text' => ['sr' => 'Zakaži Prezentaciju', 'en' => 'Book a Demo', 'it' => 'Prenota una Demo'],
                    'button_url' => '#',
                    'footer_note_1' => ['sr' => 'Besplatna proba 14 dana', 'en' => '14-day free trial', 'it' => 'Prova gratuita di 14 giorni'],
                    'footer_note_2' => ['sr' => 'Bez kreditne kartice', 'en' => 'No credit card required', 'it' => 'Nessuna carta di credito richiesta'],
                ],
            ],
            [
                'type' => 'author_bio',
                'name' => 'Author Bio & Profile',
                'category' => 'Content & Typography',
                'icon' => 'person',
                'description' => 'Author profile and personal story with avatar and social links.',
                'default_data' => [
                    'author_name' => 'Filip V.',
                    'author_role' => 'Full-stack Developer & UI Arhitekta',
                    'author_location' => 'Beograd, Srbija',
                    'author_email' => 'filip@celios.io',
                    'photo_url' => 'https://lh3.googleusercontent.com/aida/AEtjO1UU1cY31xFr14rSP0jI718ew9dhGfi6yJolDgQ_8AIxsjp2a3xkkN6yOKqbhVCLm0dflK0rbwxIw3y1Z866K6Nnu8E0eUQUC7wTrParVz4K6uNsjTNloRRLDvMJaFbG9Wtz3v1K-6UsZOdqx9YI109M5KZNCOMbqwQvnTCvlLhCE8WY-IO3670lKXgfkus3QJFiycEkhWCroXmDOw65fEE9MReqRXyrq_fuVbY9ijLVZRASocFv2L1cxg0',
                    'section_tag' => ['sr' => 'O Autoru', 'en' => 'About Author', 'it' => 'Sull\'Autore'],
                    'section_heading' => ['sr' => 'Zašto sam napravio Celios CMS?', 'en' => 'Why did I build Celios CMS?', 'it' => 'Perché ho creato Celios CMS?'],
                    'story_paragraph_1' => ['sr' => 'Spojio sam eleganciju Filament administracije sa čistim Tailwind komponentama.', 'en' => 'I combined Filament elegance with clean Tailwind components.', 'it' => 'Ho combinato l\'eleganza di Filament con i componenti Tailwind.'],
                ],
            ],
        ];
    }
}
