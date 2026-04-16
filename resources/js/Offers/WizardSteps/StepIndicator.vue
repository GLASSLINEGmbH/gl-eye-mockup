<script setup lang="ts">
import { Check, type LucideIcon } from 'lucide-vue-next';

interface Step {
    id: number;
    title: string;
    description?: string;
    icon?: LucideIcon;
}

const props = withDefaults(defineProps<{
    steps: Step[];
    currentStep: number;
    orientation?: 'horizontal' | 'vertical';
}>(), {
    orientation: 'horizontal'
});

const emit = defineEmits<{
    (e: 'selectStep', stepId: number): void
}>();

const isStepAccessible = (stepId: number) => {
    // Current step and any step before it is accessible
    return stepId <= props.currentStep;
};

const handleStepClick = (stepId: number) => {
    if (isStepAccessible(stepId)) {
        emit('selectStep', stepId);
    }
};
</script>

<template>
    <div :class="[
        'relative flex w-full transition-all duration-500',
        orientation === 'horizontal' ? 'items-center justify-between max-w-4xl mx-auto mb-12' : 'flex-col gap-8'
    ]">
        <!-- Horizontal Progress Bar -->
        <template v-if="orientation === 'horizontal'">
            <div class="absolute top-1/2 left-0 w-full h-0.5 bg-muted -translate-y-1/2 z-0"></div>
            <div class="absolute top-1/2 left-0 h-0.5 bg-primary -translate-y-1/2 z-0 transition-all duration-500 ease-in-out"
                :style="{ width: `${((currentStep - 1) / (steps.length - 1)) * 100}%` }"></div>
        </template>

        <!-- Vertical Progress Bar Background -->
        <div v-else class="absolute left-5 top-5 bottom-5 w-0.5 bg-muted/50 z-0">
            <!-- Vertical Progress Bar Active -->
            <div class="absolute top-0 left-0 w-full bg-primary transition-all duration-500 ease-in-out"
                :style="{ height: `${Math.max(0, (currentStep - 1) / (steps.length - 1)) * 100}%` }"></div>
        </div>

        <div v-for="(step, index) in steps" :key="step.id" @click="handleStepClick(step.id)" :class="[
            'relative z-10 flex group transition-all duration-300',
            isStepAccessible(step.id) ? 'cursor-pointer' : 'cursor-not-allowed opacity-60',
            orientation === 'horizontal' ? 'flex-col items-center' : 'items-start gap-4'
        ]">
            <!-- Circle / Icon -->
            <div class="flex items-center justify-center rounded-full border-2 transition-all duration-500 ease-out"
                :class="[
                    orientation === 'horizontal' ? 'w-10 h-10' : 'w-10 h-10 shrink-0',
                    currentStep > step.id
                        ? 'bg-primary border-primary text-primary-foreground shadow-lg shadow-primary/20 scale-100'
                        : currentStep === step.id
                            ? 'bg-background border-primary text-primary shadow-[0_0_0_4px_rgba(var(--primary-rgb),0.1)] scale-110'
                            : 'bg-background border-muted text-muted-foreground group-hover:border-muted-foreground/50',
                    isStepAccessible(step.id) && currentStep !== step.id ? 'hover:scale-105 active:scale-95' : ''
                ]">
                <Check v-if="currentStep > step.id" class="w-5 h-5" />
                <component :is="step.icon" v-else-if="step.icon" class="w-5 h-5" />
                <span v-else class="text-sm font-bold">{{ index + 1 }}</span>
            </div>

            <!-- Labels -->
            <div :class="[
                'flex flex-col transition-all duration-300',
                orientation === 'horizontal' ? 'absolute top-12 whitespace-nowrap items-center' : 'pt-2'
            ]">
                <span class="text-sm font-bold transition-colors duration-300" :class="[
                    currentStep === step.id ? 'text-primary' :
                        currentStep > step.id ? 'text-foreground/80' : 'text-muted-foreground'
                ]">
                    {{ step.title }}
                </span>
                <span v-if="orientation === 'vertical' && step.description"
                    class="text-xs text-muted-foreground/70 hidden md:block max-w-[180px] mt-0.5">
                    {{ step.description }}
                </span>
            </div>
        </div>
    </div>
</template>
