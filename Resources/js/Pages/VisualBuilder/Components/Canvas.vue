<script setup>
import { ref, computed } from 'vue';
import draggable from 'vuedraggable';
import HeroSection from '../Blocks/HeroSection.vue';
import TextBlock from '../Blocks/TextBlock.vue';
import FaqBlock from '../Blocks/FaqBlock.vue';
import FeaturesCards from '../Blocks/FeaturesCards.vue';
import CtaBlock from '../Blocks/CtaBlock.vue';
import AuthorBio from '../Blocks/AuthorBio.vue';
import GenericBlock from '../Blocks/GenericBlock.vue';

const props = defineProps({
    blocks: {
        type: Array,
        required: true,
    },
    catalog: {
        type: Array,
        default: () => [],
    },
    selectedBlockIndex: {
        type: Number,
        default: null,
    },
    activeLocale: {
        type: String,
        default: 'sr',
    },
    activeViewport: {
        type: String,
        default: 'desktop',
    },
    viewports: {
        type: Object,
        required: true,
    },
});

const emit = defineEmits([
    'update:blocks',
    'selectBlock',
    'insertBlockAt',
    'moveBlock',
    'duplicateBlock',
    'deleteBlock',
]);

const activeDropIndex = ref(null);
const inlinePickerIndex = ref(null);
const pickerSearch = ref('');

const blockComponents = {
    hero_section: HeroSection,
    text_block: TextBlock,
    faq_block: FaqBlock,
    features_cards: FeaturesCards,
    cta_block: CtaBlock,
    author_bio: AuthorBio,
};

const getComponentForBlock = (type) => {
    return blockComponents[type] || GenericBlock;
};

const blocksList = computed({
    get: () => props.blocks,
    set: (val) => emit('update:blocks', val),
});

const filteredCatalog = computed(() => {
    if (!pickerSearch.value) return props.catalog;
    const q = pickerSearch.value.toLowerCase();
    return props.catalog.filter(b => 
        b.name.toLowerCase().includes(q) || 
        b.type.toLowerCase().includes(q) ||
        (b.description && b.description.toLowerCase().includes(q))
    );
});

// HTML5 Drag & Drop from toolbox catalog
const onDragOver = (event, index) => {
    event.preventDefault();
    event.dataTransfer.dropEffect = 'copy';
    activeDropIndex.value = index;
};

const onDragLeave = () => {
    activeDropIndex.value = null;
};

const onDrop = (event, targetIndex) => {
    event.preventDefault();
    activeDropIndex.value = null;

    const rawData = event.dataTransfer.getData('application/json');
    if (rawData) {
        try {
            const blockDef = JSON.parse(rawData);
            emit('insertBlockAt', {
                index: targetIndex,
                block: {
                    type: blockDef.type,
                    data: JSON.parse(JSON.stringify(blockDef.default_data || {})),
                },
            });
        } catch (e) {
            console.error('Failed to parse dropped block', e);
        }
    }
};

const insertBlockFromPicker = (blockDef, index) => {
    emit('insertBlockAt', {
        index: index,
        block: {
            type: blockDef.type,
            data: JSON.parse(JSON.stringify(blockDef.default_data || {})),
        },
    });
    inlinePickerIndex.value = null;
    pickerSearch.value = '';
};
</script>

<template>
    <main class="flex-1 h-full min-h-0 min-w-0 bg-surface-container-low overflow-y-auto flex flex-col items-center p-4 sm:p-8 pb-56 transition-all relative">
        <!-- Viewport Container Frame -->
        <div
            :style="{ maxWidth: viewports[activeViewport]?.width || '100%' }"
            class="w-full bg-surface-container-lowest min-h-[calc(100vh-10rem)] rounded-3xl shadow-xl border border-surface-container-high transition-all duration-300 relative flex flex-col"
        >
            <!-- Top Drop Zone (index 0) -->
            <div
                @dragover="onDragOver($event, 0)"
                @dragleave="onDragLeave"
                @drop="onDrop($event, 0)"
                class="group relative py-2 transition-all flex items-center justify-center cursor-pointer"
            >
                <div
                    v-if="activeDropIndex === 0"
                    class="w-full mx-4 h-12 bg-primary/20 border-2 border-dashed border-primary rounded-2xl flex items-center justify-center text-xs font-bold text-primary gap-1.5 animate-pulse"
                >
                    <span class="material-symbols-outlined text-sm">add_circle</span>
                    <span>Spusti blok na vrh stranice</span>
                </div>
                <div
                    v-else
                    class="opacity-0 group-hover:opacity-100 transition-opacity flex items-center gap-2"
                >
                    <button
                        @click.stop="inlinePickerIndex = inlinePickerIndex === 0 ? null : 0"
                        type="button"
                        class="px-3 py-1 rounded-full bg-primary/10 hover:bg-primary text-primary hover:text-on-primary text-[11px] font-bold border border-primary/20 transition-all flex items-center gap-1 shadow-sm"
                        title="Dodaj blok na vrh"
                    >
                        <span class="material-symbols-outlined text-xs">add</span>
                        <span>Dodaj na vrh</span>
                    </button>
                </div>
            </div>

            <!-- Inline Block Picker Popover at Index 0 -->
            <div
                v-if="inlinePickerIndex === 0"
                class="mx-4 my-2 p-4 bg-surface-container rounded-2xl border-2 border-primary/40 shadow-2xl z-40 space-y-3"
            >
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-on-surface flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-primary text-base">dashboard_customize</span>
                        <span>Izaberite blok za dodavanje na vrh:</span>
                    </span>
                    <button
                        @click="inlinePickerIndex = null"
                        type="button"
                        class="p-1 rounded-lg text-on-surface-variant hover:bg-surface-container-high transition"
                    >
                        <span class="material-symbols-outlined text-sm">close</span>
                    </button>
                </div>

                <input
                    v-model="pickerSearch"
                    type="text"
                    placeholder="Pretraži..."
                    class="w-full px-3 py-1.5 rounded-xl bg-surface-container-lowest border border-surface-container-high text-xs text-on-surface focus:outline-none focus:ring-1 focus:ring-primary"
                />

                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 max-h-56 overflow-y-auto pr-1">
                    <button
                        v-for="b in filteredCatalog"
                        :key="b.type"
                        @click="insertBlockFromPicker(b, 0)"
                        type="button"
                        class="p-2.5 rounded-xl bg-surface-container-lowest hover:bg-primary/10 hover:border-primary border border-surface-container-high text-left transition flex items-center gap-2 group"
                    >
                        <span class="material-symbols-outlined text-base text-primary">{{ b.icon || 'widgets' }}</span>
                        <div class="min-w-0">
                            <p class="text-xs font-bold text-on-surface truncate group-hover:text-primary">{{ b.name }}</p>
                        </div>
                    </button>
                </div>
            </div>

            <!-- Empty State -->
            <div
                v-if="blocks.length === 0"
                @dragover="onDragOver($event, 0)"
                @dragleave="onDragLeave"
                @drop="onDrop($event, 0)"
                class="flex-1 flex flex-col items-center justify-center py-32 px-6 text-center border-2 border-dashed border-surface-container-high rounded-3xl m-8"
            >
                <div class="w-16 h-16 rounded-3xl bg-primary/10 text-primary flex items-center justify-center mb-4">
                    <span class="material-symbols-outlined text-3xl">add_to_photos</span>
                </div>
                <h3 class="text-xl font-bold text-on-surface mb-1">Stranica je trenutno prazna</h3>
                <p class="text-sm text-on-surface-variant max-w-sm mb-6">
                    Prevucite blokove iz levog kataloga ili izaberite početni blok:
                </p>
                <div class="flex flex-wrap items-center justify-center gap-2 max-w-md">
                    <button
                        v-for="b in catalog.slice(0, 4)"
                        :key="b.type"
                        @click="insertBlockFromPicker(b, 0)"
                        type="button"
                        class="px-3 py-2 rounded-xl bg-surface-container hover:bg-primary hover:text-on-primary text-xs font-semibold border border-surface-container-high transition flex items-center gap-1.5"
                    >
                        <span class="material-symbols-outlined text-sm">{{ b.icon || 'widgets' }}</span>
                        <span>{{ b.name }}</span>
                    </button>
                </div>
            </div>

            <!-- Draggable Sortable Blocks List -->
            <draggable
                v-model="blocksList"
                item-key="index"
                handle=".drag-handle"
                animation="200"
                ghost-class="opacity-30"
                drag-class="opacity-100"
                class="w-full flex flex-col"
            >
                <template #item="{ element: block, index }">
                    <div class="w-full flex flex-col">
                        <!-- Block Wrapper -->
                        <div
                            :id="'canvas-block-' + index"
                            @click="emit('selectBlock', index)"
                            :class="[
                                'relative group transition-all duration-150',
                                selectedBlockIndex === index
                                    ? 'ring-2 ring-primary ring-offset-2 ring-offset-surface-container-lowest z-10'
                                    : 'hover:ring-1 hover:ring-primary/40'
                            ]"
                        >
                            <!-- Floating Quick Action Toolbar on Hover / Select -->
                            <div
                                v-show="selectedBlockIndex === index"
                                class="absolute -top-3.5 right-2 sm:right-6 z-30 flex items-center gap-1 bg-surface-container-highest text-on-surface px-2 py-1 rounded-xl shadow-xl border border-surface-container-high text-xs font-semibold select-none"
                            >
                                <span class="text-[10px] text-primary uppercase font-bold px-1.5 font-mono">
                                    {{ block.type }}
                                </span>

                                <div class="h-3 w-px bg-surface-container-high"></div>

                                <!-- Drag Handle (Sortable) -->
                                <div
                                    class="drag-handle p-1 rounded hover:bg-surface-container text-on-surface-variant hover:text-primary cursor-grab active:cursor-grabbing flex items-center justify-center"
                                    title="Uhvatite i prevucite za slobodno pomeranje"
                                >
                                    <span class="material-symbols-outlined text-base">drag_indicator</span>
                                </div>

                                <!-- Move Up -->
                                <button
                                    v-if="index > 0"
                                    @click.stop="emit('moveBlock', { from: index, to: index - 1 })"
                                    class="p-1 rounded hover:bg-surface-container text-on-surface-variant hover:text-on-surface"
                                    title="Pomeri gore"
                                >
                                    <span class="material-symbols-outlined text-sm">arrow_upward</span>
                                </button>

                                <!-- Move Down -->
                                <button
                                    v-if="index < blocks.length - 1"
                                    @click.stop="emit('moveBlock', { from: index, to: index + 1 })"
                                    class="p-1 rounded hover:bg-surface-container text-on-surface-variant hover:text-on-surface"
                                    title="Pomeri dole"
                                >
                                    <span class="material-symbols-outlined text-sm">arrow_downward</span>
                                </button>

                                <!-- Duplicate -->
                                <button
                                    @click.stop="emit('duplicateBlock', index)"
                                    class="p-1 rounded hover:bg-surface-container text-on-surface-variant hover:text-primary"
                                    title="Dupliraj"
                                >
                                    <span class="material-symbols-outlined text-sm">content_copy</span>
                                </button>

                                <!-- Delete -->
                                <button
                                    @click.stop="emit('deleteBlock', index)"
                                    class="p-1 rounded hover:bg-error-container/20 text-error"
                                    title="Obriši"
                                >
                                    <span class="material-symbols-outlined text-sm">delete</span>
                                </button>
                            </div>

                            <!-- Dynamic Block Vue Component -->
                            <component
                                :is="getComponentForBlock(block.type)"
                                :type="block.type"
                                :data="block.data"
                                :locale="activeLocale"
                                :is-selected="selectedBlockIndex === index"
                            />
                        </div>

                        <!-- Inter-block Drop Zone & Inline Insert Button -->
                        <div
                            @dragover="onDragOver($event, index + 1)"
                            @dragleave="onDragLeave"
                            @drop="onDrop($event, index + 1)"
                            class="group relative py-2 transition-all flex items-center justify-center cursor-pointer"
                        >
                            <div
                                v-if="activeDropIndex === index + 1"
                                class="w-full mx-4 h-12 bg-primary/20 border-2 border-dashed border-primary rounded-2xl flex items-center justify-center text-xs font-bold text-primary gap-1.5 animate-pulse"
                            >
                                <span class="material-symbols-outlined text-sm">add_circle</span>
                                <span>Spusti blok ovde (#{{ index + 2 }})</span>
                            </div>
                            <div
                                v-else
                                class="w-full flex items-center justify-center px-4"
                            >
                                <div class="h-px bg-surface-container-high/40 flex-1 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                                <button
                                    @click.stop="inlinePickerIndex = inlinePickerIndex === index + 1 ? null : index + 1"
                                    type="button"
                                    class="mx-2 px-2.5 py-0.5 rounded-full bg-surface-container hover:bg-primary text-on-surface-variant hover:text-on-primary text-[11px] font-bold border border-surface-container-high opacity-0 group-hover:opacity-100 transition-all flex items-center gap-1 shadow-sm"
                                    title="Ubaci blok ovde"
                                >
                                    <span class="material-symbols-outlined text-xs">add</span>
                                    <span>Ubaci blok</span>
                                </button>
                                <div class="h-px bg-surface-container-high/40 flex-1 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                            </div>
                        </div>

                        <!-- Inline Block Picker Popover between blocks -->
                        <div
                            v-if="inlinePickerIndex === index + 1"
                            class="mx-4 my-2 p-4 bg-surface-container rounded-2xl border-2 border-primary/40 shadow-2xl z-40 space-y-3"
                        >
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold text-on-surface flex items-center gap-1.5">
                                    <span class="material-symbols-outlined text-primary text-base">dashboard_customize</span>
                                    <span>Izaberite blok za poziciju #{{ index + 2 }}:</span>
                                </span>
                                <button
                                    @click="inlinePickerIndex = null"
                                    type="button"
                                    class="p-1 rounded-lg text-on-surface-variant hover:bg-surface-container-high transition"
                                >
                                    <span class="material-symbols-outlined text-sm">close</span>
                                </button>
                            </div>

                            <input
                                v-model="pickerSearch"
                                type="text"
                                placeholder="Pretraži..."
                                class="w-full px-3 py-1.5 rounded-xl bg-surface-container-lowest border border-surface-container-high text-xs text-on-surface focus:outline-none focus:ring-1 focus:ring-primary"
                            />

                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 max-h-56 overflow-y-auto pr-1">
                                <button
                                    v-for="b in filteredCatalog"
                                    :key="b.type"
                                    @click="insertBlockFromPicker(b, index + 1)"
                                    type="button"
                                    class="p-2.5 rounded-xl bg-surface-container-lowest hover:bg-primary/10 hover:border-primary border border-surface-container-high text-left transition flex items-center gap-2 group"
                                >
                                    <span class="material-symbols-outlined text-base text-primary">{{ b.icon || 'widgets' }}</span>
                                    <div class="min-w-0">
                                        <p class="text-xs font-bold text-on-surface truncate group-hover:text-primary">{{ b.name }}</p>
                                    </div>
                                </button>
                            </div>
                        </div>
                    </div>
                </template>
            </draggable>

            <!-- Bottom Add Block Action Bar -->
            <div
                v-if="blocks.length > 0"
                class="p-6 border-t border-surface-container-high/60 bg-surface-container-low/40 rounded-b-3xl flex flex-col items-center justify-center gap-2 mt-4 text-center select-none"
            >
                <div class="flex items-center gap-1.5 text-xs text-on-surface-variant font-medium">
                    <span class="material-symbols-outlined text-base text-primary">add_circle</span>
                    <span>Kraj stranice • Dodajte još blokova prevlačenjem ili klikom iz kataloga</span>
                </div>
            </div>
        </div>
    </main>
</template>
