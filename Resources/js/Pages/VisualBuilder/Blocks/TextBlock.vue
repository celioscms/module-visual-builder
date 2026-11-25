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

const body = computed(() => {
    if (!props.data || !props.data.body) return '';
    const b = props.data.body;
    if (typeof b === 'object') {
        return b[props.locale] || b['sr'] || b['en'] || '';
    }
    return b || '';
});

const style = computed(() => props.data?.style || {});
const widthClass = computed(() => style.value.width || 'max-w-4xl');
const heightClass = computed(() => style.value.min_height === 'auto' ? '' : (style.value.min_height || ''));
const paddingClass = computed(() => style.value.padding_y || 'py-12');
const roundedClass = computed(() => style.value.rounded || 'rounded-3xl');
const alignClass = computed(() => style.value.text_align || 'text-left');
const cardClass = computed(() => style.value.card_style === 'flat' ? 'bg-transparent border-0 shadow-none p-0' : 'bg-surface-container-lowest border border-surface-container-high/70 p-8 sm:p-12 shadow-sm');
</script>

<template>
    <section :class="['px-6 mx-auto w-full transition-all duration-200', widthClass, heightClass, paddingClass]">
        <div :class="['prose prose-slate max-w-none text-on-surface leading-relaxed transition-all', roundedClass, alignClass, cardClass]" v-html="body || '<p class=\'text-on-surface-variant italic\'>Kliknite da unesete tekst...</p>'">
        </div>
    </section>
</template>
