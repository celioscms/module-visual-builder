<script setup>
import { ref, computed } from 'vue';

const props = defineProps({
    selectedBlock: {
        type: Object,
        default: null,
    },
    activeLocale: {
        type: String,
        default: 'sr',
    },
    locales: {
        type: Object,
        required: true,
    },
    blockIndex: {
        type: Number,
        default: 0,
    },
    totalBlocks: {
        type: Number,
        default: 1,
    },
});

const emit = defineEmits([
    'close',
    'duplicateBlock',
    'deleteBlock',
    'moveBlockUp',
    'moveBlockDown',
    'moveToTop',
    'moveToBottom',
]);

const activeTab = ref('content'); // 'content' | 'settings' | 'shapes'

const blockTitle = computed(() => {
    if (!props.selectedBlock) return '';
    return props.selectedBlock.type
        .replace(/_/g, ' ')
        .replace(/\b\w/g, l => l.toUpperCase());
});

// Ensure style object exists
if (props.selectedBlock && !props.selectedBlock.data.style) {
    props.selectedBlock.data.style = {
        width: 'max-w-7xl',
        min_height: 'auto',
        padding_y: 'py-16',
        rounded: 'rounded-3xl',
        text_align: 'text-center',
        card_style: 'card',
        shadow: 'shadow-sm',
    };
}

const isObject = (val) => typeof val === 'object' && val !== null && !Array.isArray(val);
</script>

<template>
    <aside v-if="selectedBlock" class="w-80 bg-surface-container-lowest border-l border-surface-container-high flex flex-col h-full flex-shrink-0 min-h-0 select-none shadow-lg z-20">
        <!-- Header -->
        <div class="p-4 border-b border-surface-container-high flex items-center justify-between">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-primary text-lg">tune</span>
                <div>
                    <h3 class="font-bold text-xs text-on-surface">{{ blockTitle }}</h3>
                    <p class="text-[10px] text-on-surface-variant font-mono">Pozicija: #{{ blockIndex + 1 }} od {{ totalBlocks }}</p>
                </div>
            </div>

            <div class="flex items-center gap-1">
                <button
                    @click="$emit('moveBlockUp')"
                    :disabled="blockIndex <= 0"
                    class="p-1.5 rounded-lg text-on-surface-variant hover:text-primary hover:bg-surface-container disabled:opacity-30 transition"
                    title="Pomeri GORE"
                >
                    <span class="material-symbols-outlined text-base">arrow_upward</span>
                </button>
                <button
                    @click="$emit('moveBlockDown')"
                    :disabled="blockIndex >= totalBlocks - 1"
                    class="p-1.5 rounded-lg text-on-surface-variant hover:text-primary hover:bg-surface-container disabled:opacity-30 transition"
                    title="Pomeri DOLE"
                >
                    <span class="material-symbols-outlined text-base">arrow_downward</span>
                </button>
                <button
                    @click="$emit('duplicateBlock')"
                    class="p-1.5 rounded-lg text-on-surface-variant hover:text-primary hover:bg-surface-container transition"
                    title="Dupliraj blok"
                >
                    <span class="material-symbols-outlined text-base">content_copy</span>
                </button>
                <button
                    @click="$emit('deleteBlock')"
                    class="p-1.5 rounded-lg text-error hover:bg-error-container/20 transition"
                    title="Obriši blok"
                >
                    <span class="material-symbols-outlined text-base">delete</span>
                </button>
                <button
                    @click="$emit('close')"
                    class="p-1.5 rounded-lg text-on-surface-variant hover:bg-surface-container transition"
                    title="Zatvori inspektor"
                >
                    <span class="material-symbols-outlined text-base">close</span>
                </button>
            </div>
        </div>

        <!-- Tabs -->
        <div class="flex border-b border-surface-container-high px-2 text-xs font-semibold">
            <button
                @click="activeTab = 'content'"
                :class="[
                    'py-2.5 px-2.5 border-b-2 transition-all flex items-center gap-1',
                    activeTab === 'content'
                        ? 'border-primary text-primary'
                        : 'border-transparent text-on-surface-variant hover:text-on-surface'
                ]"
            >
                <span class="material-symbols-outlined text-sm">edit</span>
                <span>Sadržaj</span>
            </button>
            <button
                @click="activeTab = 'shapes'"
                :class="[
                    'py-2.5 px-2.5 border-b-2 transition-all flex items-center gap-1',
                    activeTab === 'shapes'
                        ? 'border-primary text-primary'
                        : 'border-transparent text-on-surface-variant hover:text-on-surface'
                ]"
            >
                <span class="material-symbols-outlined text-sm">aspect_ratio</span>
                <span>Oblik & Pozicija</span>
            </button>
            <button
                @click="activeTab = 'settings'"
                :class="[
                    'py-2.5 px-2.5 border-b-2 transition-all flex items-center gap-1',
                    activeTab === 'settings'
                        ? 'border-primary text-primary'
                        : 'border-transparent text-on-surface-variant hover:text-on-surface'
                ]"
            >
                <span class="material-symbols-outlined text-sm">link</span>
                <span>Linkovi</span>
            </button>
        </div>

        <!-- Form Fields -->
        <div class="flex-1 overflow-y-auto p-4 space-y-4">
            <!-- TAB 1: Content Tab -->
            <div v-if="activeTab === 'content'" class="space-y-4">
                <div v-for="(val, fieldKey) in selectedBlock.data" :key="fieldKey" class="space-y-1">
                    <template v-if="fieldKey !== 'style'">
                        <!-- Localized field (Object with lang keys) -->
                        <template v-if="isObject(val) && (val.sr !== undefined || val.en !== undefined)">
                            <label class="block text-xs font-bold text-on-surface capitalize">
                                {{ fieldKey.replace(/_/g, ' ') }} ({{ activeLocale.toUpperCase() }})
                            </label>
                            
                            <textarea
                                v-if="fieldKey.includes('desc') || fieldKey.includes('subtitle') || fieldKey.includes('body') || fieldKey.includes('story')"
                                v-model="val[activeLocale]"
                                rows="4"
                                class="w-full p-2.5 rounded-xl bg-surface-container-low border border-surface-container-high text-xs text-on-surface leading-relaxed focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary resize-y"
                            ></textarea>
                            
                            <input
                                v-else
                                v-model="val[activeLocale]"
                                type="text"
                                class="w-full p-2.5 rounded-xl bg-surface-container-low border border-surface-container-high text-xs text-on-surface focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary"
                            />
                        </template>

                        <!-- Standard non-localized string -->
                        <template v-else-if="typeof val === 'string' && !fieldKey.includes('url') && !fieldKey.includes('link')">
                            <label class="block text-xs font-bold text-on-surface capitalize">
                                {{ fieldKey.replace(/_/g, ' ') }}
                            </label>
                            <input
                                v-model="selectedBlock.data[fieldKey]"
                                type="text"
                                class="w-full p-2.5 rounded-xl bg-surface-container-low border border-surface-container-high text-xs text-on-surface focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary"
                            />
                        </template>
                    </template>
                </div>
            </div>

            <!-- TAB 2: Shapes & Positions Tab -->
            <div v-else-if="activeTab === 'shapes'" class="space-y-5">
                <!-- Ensure style object exists -->
                <div v-if="!selectedBlock.data.style">
                    {{ (selectedBlock.data.style = {}) && '' }}
                </div>

                <!-- 0. Quick Order / Position Shift -->
                <div class="space-y-2 p-3 rounded-2xl bg-surface-container-low border border-surface-container-high">
                    <label class="block text-xs font-bold text-on-surface flex items-center justify-between">
                        <span class="flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-sm text-primary">reorder</span>
                            <span>Pozicija na stranici</span>
                        </span>
                        <span class="font-mono text-primary font-bold text-[11px]">#{{ blockIndex + 1 }} od {{ totalBlocks }}</span>
                    </label>
                    <div class="grid grid-cols-4 gap-1 text-xs">
                        <button
                            type="button"
                            @click="$emit('moveToTop')"
                            :disabled="blockIndex <= 0"
                            class="py-1 px-1 rounded-lg border text-center font-medium bg-surface-container-lowest border-surface-container-high hover:bg-surface-container disabled:opacity-30 transition flex flex-col items-center gap-0.5"
                            title="Pomeri na sam vrh"
                        >
                            <span class="material-symbols-outlined text-xs">vertical_align_top</span>
                            <span class="text-[10px]">Na vrh</span>
                        </button>
                        <button
                            type="button"
                            @click="$emit('moveBlockUp')"
                            :disabled="blockIndex <= 0"
                            class="py-1 px-1 rounded-lg border text-center font-medium bg-surface-container-lowest border-surface-container-high hover:bg-surface-container disabled:opacity-30 transition flex flex-col items-center gap-0.5"
                            title="Pomeri gore za 1 mesto"
                        >
                            <span class="material-symbols-outlined text-xs">arrow_upward</span>
                            <span class="text-[10px]">Gore</span>
                        </button>
                        <button
                            type="button"
                            @click="$emit('moveBlockDown')"
                            :disabled="blockIndex >= totalBlocks - 1"
                            class="py-1 px-1 rounded-lg border text-center font-medium bg-surface-container-lowest border-surface-container-high hover:bg-surface-container disabled:opacity-30 transition flex flex-col items-center gap-0.5"
                            title="Pomeri dole za 1 mesto"
                        >
                            <span class="material-symbols-outlined text-xs">arrow_downward</span>
                            <span class="text-[10px]">Dole</span>
                        </button>
                        <button
                            type="button"
                            @click="$emit('moveToBottom')"
                            :disabled="blockIndex >= totalBlocks - 1"
                            class="py-1 px-1 rounded-lg border text-center font-medium bg-surface-container-lowest border-surface-container-high hover:bg-surface-container disabled:opacity-30 transition flex flex-col items-center gap-0.5"
                            title="Pomeri na samo dno"
                        >
                            <span class="material-symbols-outlined text-xs">vertical_align_bottom</span>
                            <span class="text-[10px]">Na dno</span>
                        </button>
                    </div>
                </div>

                <!-- 1. Container Width -->
                <div class="space-y-2">
                    <label class="block text-xs font-bold text-on-surface flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-sm text-primary">width</span>
                        <span>Širina Kontejnera (Width)</span>
                    </label>
                    <div class="grid grid-cols-2 gap-1.5 text-xs">
                        <button
                            v-for="opt in [
                                { label: 'Usko (4xl)', val: 'max-w-4xl' },
                                { label: 'Srednje (5xl)', val: 'max-w-5xl' },
                                { label: 'Standard (7xl)', val: 'max-w-7xl' },
                                { label: 'Puna Širina', val: 'max-w-full' },
                            ]"
                            :key="opt.val"
                            type="button"
                            @click="selectedBlock.data.style.width = opt.val"
                            :class="[
                                'py-1.5 px-2 rounded-xl border text-center font-medium transition',
                                (selectedBlock.data.style.width || 'max-w-7xl') === opt.val
                                    ? 'bg-primary text-on-primary border-primary font-bold shadow-sm'
                                    : 'bg-surface-container-low text-on-surface border-surface-container-high hover:bg-surface-container'
                            ]"
                        >
                            {{ opt.label }}
                        </button>
                    </div>
                </div>

                <!-- 2. Section Min Height -->
                <div class="space-y-2">
                    <label class="block text-xs font-bold text-on-surface flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-sm text-primary">height</span>
                        <span>Visina Sekcije (Height)</span>
                    </label>
                    <div class="grid grid-cols-2 gap-1.5 text-xs">
                        <button
                            v-for="opt in [
                                { label: 'Auto (Po tekstu)', val: 'auto' },
                                { label: 'Srednja (480px)', val: 'min-h-[480px]' },
                                { label: 'Visoka (640px)', val: 'min-h-[640px]' },
                                { label: 'Pun Ekran (100vh)', val: 'min-h-[85vh]' },
                            ]"
                            :key="opt.val"
                            type="button"
                            @click="selectedBlock.data.style.min_height = opt.val"
                            :class="[
                                'py-1.5 px-2 rounded-xl border text-center font-medium transition',
                                (selectedBlock.data.style.min_height || 'auto') === opt.val
                                    ? 'bg-primary text-on-primary border-primary font-bold shadow-sm'
                                    : 'bg-surface-container-low text-on-surface border-surface-container-high hover:bg-surface-container'
                            ]"
                        >
                            {{ opt.label }}
                        </button>
                    </div>
                </div>

                <!-- 3. Corner Radius / Shapes -->
                <div class="space-y-2">
                    <label class="block text-xs font-bold text-on-surface flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-sm text-primary">rounded_corner</span>
                        <span>Oblik Uglova (Corner Radius)</span>
                    </label>
                    <div class="grid grid-cols-4 gap-1 text-xs">
                        <button
                            v-for="opt in [
                                { label: 'Oštro', val: 'rounded-none' },
                                { label: 'Blago', val: 'rounded-xl' },
                                { label: 'Srednje', val: 'rounded-2xl' },
                                { label: 'Izraženo', val: 'rounded-3xl' },
                            ]"
                            :key="opt.val"
                            type="button"
                            @click="selectedBlock.data.style.rounded = opt.val"
                            :class="[
                                'py-1.5 px-1 rounded-xl border text-center font-medium transition',
                                (selectedBlock.data.style.rounded || 'rounded-3xl') === opt.val
                                    ? 'bg-primary text-on-primary border-primary font-bold shadow-sm'
                                    : 'bg-surface-container-low text-on-surface border-surface-container-high hover:bg-surface-container'
                            ]"
                        >
                            {{ opt.label }}
                        </button>
                    </div>
                </div>

                <!-- 4. Vertical Spacing (Padding) -->
                <div class="space-y-2">
                    <label class="block text-xs font-bold text-on-surface flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-sm text-primary">unfold_more</span>
                        <span>Vertikalni Razmak (Padding)</span>
                    </label>
                    <div class="grid grid-cols-4 gap-1 text-xs">
                        <button
                            v-for="opt in [
                                { label: '0px', val: 'py-0' },
                                { label: '24px', val: 'py-6' },
                                { label: '48px', val: 'py-12' },
                                { label: '80px', val: 'py-20' },
                            ]"
                            :key="opt.val"
                            type="button"
                            @click="selectedBlock.data.style.padding_y = opt.val"
                            :class="[
                                'py-1.5 px-1 rounded-xl border text-center font-medium transition',
                                (selectedBlock.data.style.padding_y || 'py-16') === opt.val
                                    ? 'bg-primary text-on-primary border-primary font-bold shadow-sm'
                                    : 'bg-surface-container-low text-on-surface border-surface-container-high hover:bg-surface-container'
                            ]"
                        >
                            {{ opt.label }}
                        </button>
                    </div>
                </div>

                <!-- 5. Content Alignment & Position -->
                <div class="space-y-2">
                    <label class="block text-xs font-bold text-on-surface flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-sm text-primary">format_align_center</span>
                        <span>Poravnanje Sadržaja (Alignment)</span>
                    </label>
                    <div class="grid grid-cols-3 gap-1.5 text-xs">
                        <button
                            v-for="opt in [
                                { label: 'Levo', val: 'text-left', icon: 'format_align_left' },
                                { label: 'Centar', val: 'text-center', icon: 'format_align_center' },
                                { label: 'Desno', val: 'text-right', icon: 'format_align_right' },
                            ]"
                            :key="opt.val"
                            type="button"
                            @click="selectedBlock.data.style.text_align = opt.val"
                            :class="[
                                'py-1.5 px-2 rounded-xl border flex items-center justify-center gap-1 font-medium transition',
                                (selectedBlock.data.style.text_align || 'text-center') === opt.val
                                    ? 'bg-primary text-on-primary border-primary font-bold shadow-sm'
                                    : 'bg-surface-container-low text-on-surface border-surface-container-high hover:bg-surface-container'
                            ]"
                        >
                            <span class="material-symbols-outlined text-sm">{{ opt.icon }}</span>
                            <span>{{ opt.label }}</span>
                        </button>
                    </div>
                </div>

                <!-- 6. Card Frame Style -->
                <div class="space-y-2">
                    <label class="block text-xs font-bold text-on-surface flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-sm text-primary">layers</span>
                        <span>Izgled Okvira (Card Style)</span>
                    </label>
                    <div class="grid grid-cols-2 gap-1.5 text-xs">
                        <button
                            v-for="opt in [
                                { label: 'Uokvirena Kartica', val: 'card' },
                                { label: 'Ravno / Bez Okvira', val: 'flat' },
                            ]"
                            :key="opt.val"
                            type="button"
                            @click="selectedBlock.data.style.card_style = opt.val"
                            :class="[
                                'py-1.5 px-2 rounded-xl border text-center font-medium transition',
                                (selectedBlock.data.style.card_style || 'card') === opt.val
                                    ? 'bg-primary text-on-primary border-primary font-bold shadow-sm'
                                    : 'bg-surface-container-low text-on-surface border-surface-container-high hover:bg-surface-container'
                            ]"
                        >
                            {{ opt.label }}
                        </button>
                    </div>
                </div>
            </div>

            <!-- TAB 3: Settings / Links Tab -->
            <div v-else class="space-y-4">
                <div v-for="(val, fieldKey) in selectedBlock.data" :key="fieldKey" class="space-y-1">
                    <template v-if="typeof val === 'string' && (fieldKey.includes('url') || fieldKey.includes('link') || fieldKey.includes('email') || fieldKey.includes('location'))">
                        <label class="block text-xs font-bold text-on-surface capitalize">
                            {{ fieldKey.replace(/_/g, ' ') }}
                        </label>
                        <input
                            v-model="selectedBlock.data[fieldKey]"
                            type="text"
                            class="w-full p-2.5 rounded-xl bg-surface-container-low border border-surface-container-high text-xs text-on-surface focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary"
                        />
                    </template>
                </div>
            </div>
        </div>
    </aside>
</template>
