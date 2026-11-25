<script setup>
defineProps({
    pageTitle: {
        type: String,
        default: 'Stranica',
    },
    pageSlug: {
        type: String,
        default: '',
    },
    backUrl: {
        type: String,
        required: true,
    },
    activeLocale: {
        type: String,
        required: true,
    },
    locales: {
        type: Object,
        required: true,
    },
    activeViewport: {
        type: String,
        default: 'desktop',
    },
    viewports: {
        type: Object,
        required: true,
    },
    isSaving: {
        type: Boolean,
        default: false,
    },
    isPublishing: {
        type: Boolean,
        default: false,
    },
    hasUnsavedChanges: {
        type: Boolean,
        default: false,
    },
    canUndo: {
        type: Boolean,
        default: false,
    },
    canRedo: {
        type: Boolean,
        default: false,
    },
});

defineEmits([
    'update:activeLocale',
    'update:activeViewport',
    'undo',
    'redo',
    'saveDraft',
    'publish',
]);
</script>

<template>
    <header class="h-16 bg-surface-container-lowest border-b border-surface-container-high/80 px-4 flex items-center justify-between z-30 sticky top-0 shadow-sm select-none">
        <!-- Left: Back to CMS & Page Info -->
        <div class="flex items-center gap-3">
            <a
                :href="backUrl"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-surface-container hover:bg-surface-container-high text-on-surface font-semibold text-xs transition-colors"
                title="Nazad u Filament CMS"
            >
                <span class="material-symbols-outlined text-base">arrow_back</span>
                <span>CMS Admin</span>
            </a>

            <div class="h-5 w-px bg-surface-container-high"></div>

            <div class="flex items-center gap-2">
                <span class="font-bold text-sm text-on-surface truncate max-w-[200px] sm:max-w-xs">{{ pageTitle }}</span>
                <span v-if="hasUnsavedChanges" class="px-2 py-0.5 rounded-full bg-amber-500/15 text-amber-600 dark:text-amber-400 font-bold text-[10px] uppercase tracking-wider border border-amber-500/20">
                    Nesačuvano
                </span>
                <span v-else class="px-2 py-0.5 rounded-full bg-emerald-500/15 text-emerald-600 dark:text-emerald-400 font-bold text-[10px] uppercase tracking-wider border border-emerald-500/20">
                    Sinhronizovano
                </span>
            </div>
        </div>

        <!-- Center: Responsive Viewports & History -->
        <div class="flex items-center gap-2 bg-surface-container-low p-1 rounded-2xl border border-surface-container-high">
            <button
                v-for="(vp, key) in viewports"
                :key="key"
                @click="$emit('update:activeViewport', key)"
                type="button"
                :class="[
                    'px-3 py-1 rounded-xl text-xs font-semibold flex items-center gap-1.5 transition-all',
                    activeViewport === key
                        ? 'bg-surface-container-lowest text-primary shadow-sm'
                        : 'text-on-surface-variant hover:text-on-surface'
                ]"
                :title="vp.name + ' (' + vp.width + ')'"
            >
                <span class="material-symbols-outlined text-base">{{ vp.icon }}</span>
                <span class="hidden md:inline">{{ vp.name }}</span>
            </button>

            <div class="h-4 w-px bg-surface-container-high mx-1"></div>

            <!-- Undo / Redo -->
            <button
                @click="$emit('undo')"
                :disabled="!canUndo"
                type="button"
                class="p-1.5 rounded-xl text-on-surface-variant hover:text-on-surface disabled:opacity-40 disabled:hover:text-on-surface-variant transition"
                title="Poništi (Undo)"
            >
                <span class="material-symbols-outlined text-base">undo</span>
            </button>
            <button
                @click="$emit('redo')"
                :disabled="!canRedo"
                type="button"
                class="p-1.5 rounded-xl text-on-surface-variant hover:text-on-surface disabled:opacity-40 disabled:hover:text-on-surface-variant transition"
                title="Ponovi (Redo)"
            >
                <span class="material-symbols-outlined text-base">redo</span>
            </button>
        </div>

        <!-- Right: Language Selector, Save Draft & Publish -->
        <div class="flex items-center gap-2.5">
            <!-- Language Switcher -->
            <div class="flex items-center bg-surface-container-low p-1 rounded-2xl border border-surface-container-high">
                <button
                    v-for="(label, code) in locales"
                    :key="code"
                    @click="$emit('update:activeLocale', code)"
                    type="button"
                    :class="[
                        'px-2.5 py-1 rounded-xl text-xs font-bold transition-all uppercase',
                        activeLocale === code
                            ? 'bg-primary text-on-primary shadow-sm'
                            : 'text-on-surface-variant hover:text-on-surface'
                    ]"
                >
                    {{ code }}
                </button>
            </div>

            <!-- Save Draft -->
            <button
                @click="$emit('saveDraft')"
                :disabled="isSaving"
                type="button"
                class="px-4 py-2 rounded-xl bg-surface-container hover:bg-surface-container-high text-on-surface font-semibold text-xs transition inline-flex items-center gap-1.5 border border-surface-container-high"
            >
                <span class="material-symbols-outlined text-base" :class="{ 'animate-spin': isSaving }">
                    {{ isSaving ? 'progress_activity' : 'save' }}
                </span>
                <span>{{ isSaving ? 'Čuvanje...' : 'Sačuvaj Nacrt' }}</span>
            </button>

            <!-- Publish Live -->
            <button
                @click="$emit('publish')"
                :disabled="isPublishing"
                type="button"
                class="px-4 py-2 rounded-xl bg-primary hover:bg-primary-dim text-on-primary font-bold text-xs shadow-sm transition inline-flex items-center gap-1.5"
            >
                <span class="material-symbols-outlined text-base" :class="{ 'animate-spin': isPublishing }">
                    {{ isPublishing ? 'progress_activity' : 'rocket_launch' }}
                </span>
                <span>{{ isPublishing ? 'Objavljivanje...' : 'Objavi Stranicu' }}</span>
            </button>
        </div>
    </header>
</template>
