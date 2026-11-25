<script setup>
import { computed } from 'vue';

const props = defineProps({
    type: {
        type: String,
        required: true,
    },
    data: {
        type: Object,
        required: true,
    },
    locale: {
        type: String,
        default: 'sr',
    },
    isSelected: {
        type: Boolean,
        default: false,
    },
});

const blockName = computed(() => {
    return props.type.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
});

const style = computed(() => props.data?.style || {});
const widthClass = computed(() => style.value.width || 'max-w-5xl');
const heightClass = computed(() => style.value.min_height === 'auto' ? '' : (style.value.min_height || ''));
const paddingClass = computed(() => style.value.padding_y || 'py-12');
const roundedClass = computed(() => style.value.rounded || 'rounded-3xl');
</script>

<template>
    <section :class="['px-6 mx-auto w-full transition-all duration-200', widthClass, heightClass, paddingClass]">
        <div :class="['bg-surface-container-lowest border-2 border-dashed border-surface-container-high/80 p-8 text-center flex flex-col items-center justify-center gap-3', roundedClass]">
            <div class="w-12 h-12 rounded-2xl bg-primary/10 text-primary flex items-center justify-center">
                <span class="material-symbols-outlined text-2xl">widgets</span>
            </div>
            <h3 class="text-xl font-bold text-on-surface">
                {{ blockName }}
            </h3>
            <p class="text-xs text-on-surface-variant font-mono bg-surface-container px-3 py-1 rounded-full">
                Type: {{ type }}
            </p>
            <p class="text-xs text-on-surface-variant max-w-md">
                Kliknite na ovaj blok kako biste konfigurisali njegove parametre u desnom panelu.
            </p>
        </div>
    </section>
</template>
