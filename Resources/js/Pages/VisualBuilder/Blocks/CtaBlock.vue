<script setup>
import { computed } from 'vue';

const props = defineProps({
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

const getLocalized = (field, fallback = '') => {
    if (!props.data || !props.data[field]) return fallback;
    const val = props.data[field];
    if (typeof val === 'object') {
        return val[props.locale] || val['sr'] || val['en'] || fallback;
    }
    return val || fallback;
};

const pill = computed(() => getLocalized('status_pill', ''));
const heading = computed(() => getLocalized('heading', 'Započnite izgradnju projekta'));
const text = computed(() => getLocalized('text', ''));
const buttonText = computed(() => getLocalized('button_text', 'Zakaži Prezentaciju'));
const buttonUrl = computed(() => props.data?.button_url || '#');
const note1 = computed(() => getLocalized('footer_note_1', ''));
const note2 = computed(() => getLocalized('footer_note_2', ''));
const style = computed(() => props.data?.style || {});
const widthClass = computed(() => style.value.width || 'max-w-5xl');
const heightClass = computed(() => style.value.min_height === 'auto' ? '' : (style.value.min_height || ''));
const paddingClass = computed(() => style.value.padding_y || 'py-16');
const alignClass = computed(() => style.value.text_align || 'text-center');
const roundedClass = computed(() => style.value.rounded || 'rounded-3xl');
const cardClass = computed(() => style.value.card_style === 'flat' ? 'bg-surface-container/50 border-0 shadow-none' : 'bg-gradient-to-br from-primary/15 via-surface-container to-secondary/15 border border-primary/20 shadow-lg');
</script>

<template>
    <section :class="['px-6 mx-auto w-full transition-all duration-200', widthClass, heightClass, paddingClass]">
        <div :class="['p-8 sm:p-14 relative overflow-hidden transition-all', alignClass, roundedClass, cardClass]">
            <div v-if="pill" class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-primary/20 text-primary text-xs font-bold uppercase tracking-wider mb-4 border border-primary/30">
                <span class="w-2 h-2 rounded-full bg-primary animate-pulse"></span>
                <span>{{ pill }}</span>
            </div>

            <h2 class="text-3xl sm:text-5xl font-extrabold text-on-surface tracking-tight max-w-2xl mx-auto">
                {{ heading }}
            </h2>

            <p v-if="text" class="mt-4 text-base sm:text-lg text-on-surface-variant max-w-xl mx-auto leading-relaxed">
                {{ text }}
            </p>

            <div class="mt-8 flex justify-center">
                <a :href="buttonUrl" class="px-8 py-3.5 rounded-2xl bg-primary text-on-primary font-bold text-base shadow-md hover:bg-primary-dim transition inline-flex items-center gap-2">
                    <span>{{ buttonText }}</span>
                    <span class="material-symbols-outlined text-lg">arrow_forward</span>
                </a>
            </div>

            <div v-if="note1 || note2" class="mt-6 flex flex-wrap items-center justify-center gap-6 text-xs text-on-surface-variant font-medium">
                <span v-if="note1" class="flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-sm text-primary">check</span>
                    <span>{{ note1 }}</span>
                </span>
                <span v-if="note2" class="flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-sm text-primary">lock</span>
                    <span>{{ note2 }}</span>
                </span>
            </div>
        </div>
    </section>
</template>
