<script setup lang="ts">
import { ref, computed } from 'vue';
import { Check, ChevronsUpDown, X } from 'lucide-vue-next';
import { cn } from '@/shared/lib/utils';
import { Button } from '@/shared/components/ui/button';
import {
  Command,
  CommandEmpty,
  CommandGroup,
  CommandInput,
  CommandItem,
  CommandList,
  CommandSeparator,
} from '@/shared/components/ui/command';
import {
  Popover,
  PopoverContent,
  PopoverTrigger,
} from '@/shared/components/ui/popover';
import { Badge } from '@/shared/components/ui/badge';

interface Option {
  label: string;
  value: string | number;
}

const props = defineProps<{
  options: Option[];
  modelValue?: (string | number)[];
  placeholder?: string;
  label?: string; // e.g. "Status"
  allLabel?: string; // e.g. "Alle Status"
}>();

const emit = defineEmits(['update:modelValue', 'change']);

const open = ref(false);

const selectedValues = computed({
  get: () => props.modelValue || [],
  set: (val) => {
    emit('update:modelValue', val);
    emit('change', val);
  },
});

const selectedOptions = computed(() => {
  return props.options.filter(opt => selectedValues.value.includes(opt.value));
});

const toggleOption = (value: string | number) => {
  const current = [...selectedValues.value];
  const index = current.indexOf(value);
  if (index >= 0) {
    current.splice(index, 1);
  } else {
    current.push(value);
  }
  selectedValues.value = current;
};

const clear = (e: Event) => {
    e.stopPropagation();
    selectedValues.value = [];
}
</script>

<template>
  <Popover v-model:open="open">
    <PopoverTrigger as-child>
      <Button
        variant="outline"
        role="combobox"
        :aria-expanded="open"
        class="justify-between h-auto min-h-[40px] bg-white/50 dark:bg-zinc-900/50 border-zinc-200 dark:border-white/10"
      >
        <div class="flex flex-wrap gap-1 items-center overflow-hidden">
            <span v-if="selectedValues.length === 0" class="text-muted-foreground font-normal truncate">
                {{ allLabel || placeholder || label }}
            </span>
            <div v-else class="flex flex-wrap gap-1">
                <Badge
                    v-for="option in selectedOptions.slice(0, 2)"
                    :key="option.value"
                    variant="secondary"
                    class="rounded-sm px-1 font-normal"
                >
                    {{ option.label }}
                </Badge>
                <Badge
                    v-if="selectedOptions.length > 2"
                    variant="secondary"
                    class="rounded-sm px-1 font-normal"
                >
                    +{{ selectedOptions.length - 2 }}
                </Badge>
            </div>
        </div>
        <div class="flex items-center ml-2 shrink-0">
            <X v-if="selectedValues.length > 0"
               class="h-4 w-4 opacity-50 hover:opacity-100 mr-2 cursor-pointer"
               @click="clear" 
            />
            <ChevronsUpDown class="h-4 w-4 opacity-50" />
        </div>
      </Button>
    </PopoverTrigger>
    <PopoverContent class="w-[200px] p-0" align="start">
      <Command>
        <CommandInput :placeholder="placeholder || 'Suchen...'" />
        <CommandEmpty>Keine Ergebnisse.</CommandEmpty>
        <CommandList class="max-h-[300px] overflow-y-auto">
          <CommandGroup>
            <CommandItem
              v-for="option in options"
              :key="option.value"
              :value="option.label"
              @select="toggleOption(option.value)"
            >
              <div
                :class="cn(
                  'mr-2 flex h-4 w-4 items-center justify-center rounded-sm border border-primary',
                  selectedValues.includes(option.value)
                    ? 'bg-primary text-primary-foreground'
                    : 'opacity-50 [&_svg]:invisible'
                )"
              >
                <Check class="h-4 w-4" />
              </div>
              <span>{{ option.label }}</span>
            </CommandItem>
          </CommandGroup>
            <CommandSeparator v-if="selectedValues.length > 0" />
            <CommandGroup v-if="selectedValues.length > 0">
                <CommandItem
                    :value="'clear'"
                    class="justify-center text-center"
                    @select="selectedValues = []"
                >
                    Auswahl aufheben
                </CommandItem>
            </CommandGroup>
        </CommandList>
      </Command>
    </PopoverContent>
  </Popover>
</template>
