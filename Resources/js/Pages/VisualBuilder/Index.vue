<script setup>
import { ref, computed, watch, nextTick } from 'vue';
import { Head } from '@inertiajs/vue3';
import axios from 'axios';
import TopNav from './Components/TopNav.vue';
import ToolboxSidebar from './Components/ToolboxSidebar.vue';
import Canvas from './Components/Canvas.vue';
import InspectorSidebar from './Components/InspectorSidebar.vue';

const props = defineProps({
    page: {
        type: Object,
        required: true,
    },
    initialBlocks: {
        type: Array,
        default: () => [],
    },
    blockCatalog: {
        type: Array,
        required: true,
    },
    locales: {
        type: Object,
        required: true,
    },
    defaultLocale: {
        type: String,
        default: 'sr',
    },
    viewports: {
        type: Object,
        required: true,
    },
    backUrl: {
        type: String,
        required: true,
    },
    publicUrl: {
        type: String,
        required: true,
    },
});

// Reactive state
const blocks = ref(JSON.parse(JSON.stringify(props.initialBlocks || [])));
const selectedBlockIndex = ref(blocks.value.length > 0 ? 0 : null);
const activeLocale = ref(props.defaultLocale);
const activeViewport = ref('desktop');
const isSaving = ref(false);
const isPublishing = ref(false);
const hasUnsavedChanges = ref(false);
const notificationMessage = ref(null);
const notificationType = ref('success');

// History Stack (Undo / Redo)
const history = ref([JSON.stringify(blocks.value)]);
const historyIndex = ref(0);
let isPerformingHistoryAction = false;

const canUndo = computed(() => historyIndex.value > 0);
const canRedo = computed(() => historyIndex.value < history.value.length - 1);

const pushHistory = () => {
    if (isPerformingHistoryAction) return;
    const currentState = JSON.stringify(blocks.value);
    if (currentState === history.value[historyIndex.value]) return;

    // Prune forward history
    history.value = history.value.slice(0, historyIndex.value + 1);
    history.value.push(currentState);
    historyIndex.value++;
    hasUnsavedChanges.value = true;
};

const undo = () => {
    if (!canUndo.value) return;
    isPerformingHistoryAction = true;
    historyIndex.value--;
    blocks.value = JSON.parse(history.value[historyIndex.value]);
    isPerformingHistoryAction = false;
};

const redo = () => {
    if (!canRedo.value) return;
    isPerformingHistoryAction = true;
    historyIndex.value++;
    blocks.value = JSON.parse(history.value[historyIndex.value]);
    isPerformingHistoryAction = false;
};

// Deep watch blocks for changes
watch(
    blocks,
    () => {
        pushHistory();
    },
    { deep: true }
);

// Block management actions
const onAddBlock = async (blockDef) => {
    const newBlock = {
        type: blockDef.type,
        data: JSON.parse(JSON.stringify(blockDef.default_data || {})),
    };
    blocks.value.push(newBlock);
    selectedBlockIndex.value = blocks.value.length - 1;
    await nextTick();
    const el = document.getElementById(`canvas-block-${blocks.value.length - 1}`);
    if (el) {
        el.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
};

const onInsertBlockAt = async ({ index, block }) => {
    blocks.value.splice(index, 0, block);
    selectedBlockIndex.value = index;
    await nextTick();
    const el = document.getElementById(`canvas-block-${index}`);
    if (el) {
        el.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
};

const onMoveBlock = ({ from, to }) => {
    if (from === to || to < 0 || to >= blocks.value.length) return;
    const item = blocks.value.splice(from, 1)[0];
    blocks.value.splice(to, 0, item);
    selectedBlockIndex.value = to;
};

const onDuplicateBlock = (index = selectedBlockIndex.value) => {
    if (index === null || index < 0 || index >= blocks.value.length) return;
    const clone = JSON.parse(JSON.stringify(blocks.value[index]));
    blocks.value.splice(index + 1, 0, clone);
    selectedBlockIndex.value = index + 1;
};

const onDeleteBlock = (index = selectedBlockIndex.value) => {
    if (index === null || index < 0 || index >= blocks.value.length) return;
    blocks.value.splice(index, 1);
    if (blocks.value.length === 0) {
        selectedBlockIndex.value = null;
    } else if (selectedBlockIndex.value >= blocks.value.length) {
        selectedBlockIndex.value = blocks.value.length - 1;
    }
};

const showNotification = (msg, type = 'success') => {
    notificationMessage.value = msg;
    notificationType.value = type;
    setTimeout(() => {
        notificationMessage.value = null;
    }, 4000);
};

// API Persistence Actions
const saveDraft = async () => {
    isSaving.value = true;
    try {
        const response = await axios.post(`/admin/visual-builder/${props.page.id}/draft`, {
            blocks: blocks.value,
        });
        if (response.data.success) {
            hasUnsavedChanges.value = false;
            showNotification('Nacrt stranice je uspešno sačuvan!');
        }
    } catch (e) {
        console.error('Failed to save draft', e);
        showNotification('Greška pri čuvanju nacrta.', 'error');
    } finally {
        isSaving.value = false;
    }
};

const publish = async () => {
    isPublishing.value = true;
    try {
        const response = await axios.post(`/admin/visual-builder/${props.page.id}/publish`, {
            blocks: blocks.value,
        });
        if (response.data.success) {
            hasUnsavedChanges.value = false;
            showNotification('Stranica je uspešno objavljena na sajtu!');
        }
    } catch (e) {
        console.error('Failed to publish', e);
        showNotification('Greška pri objavljivanju.', 'error');
    } finally {
        isPublishing.value = false;
    }
};

const pageLocalizedTitle = computed(() => {
    const t = props.page?.title;
    if (typeof t === 'object') {
        return t[activeLocale.value] || t['sr'] || t['en'] || 'Uređivanje Stranice';
    }
    return t || 'Uređivanje Stranice';
});
</script>

<template>
    <Head :title="'Visual Designer - ' + pageLocalizedTitle" />

    <div class="h-screen w-screen flex flex-col bg-surface font-sans text-on-surface overflow-hidden">
        <!-- Toast Notification Alert -->
        <transition
            enter-active-class="transition ease-out duration-300 transform"
            enter-from-class="opacity-0 -translate-y-4"
            enter-to-class="opacity-100 translate-y-0"
            leave-active-class="transition ease-in duration-200 transform"
            leave-from-class="opacity-100 translate-y-0"
            leave-to-class="opacity-0 -translate-y-4"
        >
            <div
                v-if="notificationMessage"
                class="fixed top-20 right-6 z-50 flex items-center gap-3 px-4 py-3 rounded-2xl shadow-xl border text-xs font-bold"
                :class="notificationType === 'error' ? 'bg-error-container text-on-error-container border-error/20' : 'bg-surface-container-highest text-primary border-primary/20'"
            >
                <span class="material-symbols-outlined text-lg">
                    {{ notificationType === 'error' ? 'error' : 'check_circle' }}
                </span>
                <span>{{ notificationMessage }}</span>
            </div>
        </transition>

        <!-- Top Navigation -->
        <TopNav
            :page-title="pageLocalizedTitle"
            :back-url="backUrl"
            :active-locale="activeLocale"
            :locales="locales"
            :active-viewport="activeViewport"
            :viewports="viewports"
            :is-saving="isSaving"
            :is-publishing="isPublishing"
            :has-unsaved-changes="hasUnsavedChanges"
            :can-undo="canUndo"
            :can-redo="canRedo"
            @update:active-locale="activeLocale = $event"
            @update:active-viewport="activeViewport = $event"
            @undo="undo"
            @redo="redo"
            @save-draft="saveDraft"
            @publish="publish"
        />

        <!-- Main 3-Column Interactive Layout -->
        <div class="flex-1 flex min-h-0 min-w-0 overflow-hidden">
            <!-- Left: Component Toolbox Catalog -->
            <ToolboxSidebar
                :catalog="blockCatalog"
                @add-block="onAddBlock"
            />

            <!-- Center: Interactive Live Canvas -->
            <Canvas
                v-model:blocks="blocks"
                :catalog="blockCatalog"
                :selected-block-index="selectedBlockIndex"
                :active-locale="activeLocale"
                :active-viewport="activeViewport"
                :viewports="viewports"
                @select-block="selectedBlockIndex = $event"
                @insert-block-at="onInsertBlockAt"
                @move-block="onMoveBlock"
                @duplicate-block="onDuplicateBlock"
                @delete-block="onDeleteBlock"
            />

            <!-- Right: Properties Inspector Panel -->
            <InspectorSidebar
                v-if="selectedBlockIndex !== null && blocks[selectedBlockIndex]"
                :selected-block="blocks[selectedBlockIndex]"
                :active-locale="activeLocale"
                :locales="locales"
                :block-index="selectedBlockIndex"
                :total-blocks="blocks.length"
                @close="selectedBlockIndex = null"
                @move-block-up="onMoveBlock({ from: selectedBlockIndex, to: selectedBlockIndex - 1 })"
                @move-block-down="onMoveBlock({ from: selectedBlockIndex, to: selectedBlockIndex + 1 })"
                @move-to-top="onMoveBlock({ from: selectedBlockIndex, to: 0 })"
                @move-to-bottom="onMoveBlock({ from: selectedBlockIndex, to: blocks.length - 1 })"
                @duplicate-block="onDuplicateBlock(selectedBlockIndex)"
                @delete-block="onDeleteBlock(selectedBlockIndex)"
            />
        </div>
    </div>
</template>
