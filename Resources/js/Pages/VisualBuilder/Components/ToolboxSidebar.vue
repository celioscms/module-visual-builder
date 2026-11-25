<script setup>
import { computed, ref } from 'vue';

const props = defineProps({
    catalog: {
        type: Array,
        required: true,
    },
});

const emit = defineEmits(['addBlock']);

const searchQuery = ref('');
const selectedCategory = ref('all');

const categories = computed(() => {
    const set = new Set(props.catalog.map(b => b.category || 'Ostalo'));
    return ['all', ...Array.from(set)];
});

const filteredBlocks = computed(() => {
    return props.catalog.filter(block => {
        const matchesCat = selectedCategory.value === 'all' || (block.category || 'Ostalo') === selectedCategory.value;
        const matchesQuery = !searchQuery.value || 
            block.name.toLowerCase().includes(searchQuery.value.toLowerCase()) || 
            block.type.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
            (block.description && block.description.toLowerCase().includes(searchQuery.value.toLowerCase()));
        return matchesCat && matchesQuery;
    });
});

const onDragStart = (event, block) => {
    event.dataTransfer.effectAllowed = 'copy';
    event.dataTransfer.setData('application/json', JSON.stringify(block));
};
</script>

<template>
    <aside class="w-80 bg-surface-container-lowest border-r border-surface-container-high flex flex-col h-full flex-shrink-0 min-h-0 select-none">
        <!-- Header & Search -->
        <div class="p-4 border-b border-surface-container-high space-y-3">
            <div class="flex items-center justify-between">
                <span class="font-bold text-sm text-on-surface flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary text-lg">dashboard_customize</span>
                    <span>Katalog Blokova</span>
                </span>
                <span class="text-[11px] font-semibold text-on-surface-variant bg-surface-container px-2 py-0.5 rounded-full">
                    {{ filteredBlocks.length }}
                </span>
            </div>

            <div class="relative">
                <span class="material-symbols-outlined absolute left-3 top-2.5 text-on-surface-variant text-base">search</span>
                <input
                    v-model="searchQuery"
                    type="text"
                    placeholder="Pretraži blokove..."
                    class="w-full pl-9 pr-3 py-1.5 rounded-xl bg-surface-container-low border border-surface-container-high text-xs text-on-surface placeholder:text-on-surface-variant focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary"
                />
            </div>

            <!-- Categories Tabs -->
            <div class="flex items-center gap-1.5 overflow-x-auto pb-1 scrollbar-none text-xs">
                <button
                    v-for="cat in categories"
                    :key="cat"
                    @click="selectedCategory = cat"
                    type="button"
                    :class="[
                        'px-2.5 py-1 rounded-lg font-medium whitespace-nowrap transition-colors',
                        selectedCategory === cat
                            ? 'bg-primary text-on-primary font-semibold'
                            : 'bg-surface-container hover:bg-surface-container-high text-on-surface-variant hover:text-on-surface'
                    ]"
                >
                    {{ cat === 'all' ? 'Svi' : cat }}
                </button>
            </div>
        </div>

        <!-- Draggable Block Cards -->
        <div class="flex-1 overflow-y-auto p-4 space-y-3">
            <p class="text-[11px] font-semibold text-outline uppercase tracking-wider mb-2">
                Prevucite ili kliknite za dodavanje:
            </p>

            <div
                v-for="block in filteredBlocks"
                :key="block.type"
                draggable="true"
                @dragstart="onDragStart($event, block)"
                @click="emit('addBlock', block)"
                class="group p-3.5 rounded-2xl bg-surface-container-low border border-surface-container-high/80 hover:border-primary/50 hover:bg-surface-container-high/50 hover:shadow-sm cursor-grab active:cursor-grabbing transition-all flex items-start gap-3.5"
            >
                <div class="w-10 h-10 rounded-xl bg-surface-container-high text-primary flex items-center justify-center flex-shrink-0 group-hover:bg-primary group-hover:text-on-primary transition-colors">
                    <span class="material-symbols-outlined text-xl">{{ block.icon || 'widgets' }}</span>
                </div>

                <div class="flex-1 min-w-0">
                    <div class="flex items-center justify-between">
                        <h4 class="font-bold text-xs text-on-surface truncate group-hover:text-primary transition-colors">
                            {{ block.name }}
                        </h4>
                        <span class="material-symbols-outlined text-sm text-outline group-hover:text-primary opacity-0 group-hover:opacity-100 transition-opacity">
                            add_circle
                        </span>
                    </div>
                    <p class="text-[11px] text-on-surface-variant line-clamp-2 mt-0.5 leading-snug">
                        {{ block.description }}
                    </p>
                </div>
            </div>
        </div>
    </aside>
</template>
