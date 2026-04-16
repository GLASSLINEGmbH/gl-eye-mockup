import { ref } from 'vue';

export interface UseImageUploadOptions {
    maxSizeMB?: number;
    acceptedTypes?: string[];
}

export function useImageUpload(options: UseImageUploadOptions = {}) {
    const { maxSizeMB = 2 } = options;

    const imageFile = ref<File | null>(null);
    const imagePreview = ref<string | null>(null);
    const imageInput = ref<HTMLInputElement | null>(null);

    const handleImageSelect = (event: Event) => {
        const target = event.target as HTMLInputElement;
        const file = target.files?.[0];
        if (!file) return;

        if (!file.type.startsWith('image/')) {
            alert('Please select an image file.');
            return;
        }

        const maxSizeBytes = maxSizeMB * 1024 * 1024;
        if (file.size > maxSizeBytes) {
            alert(
                `File is too large. Please select a file under ${maxSizeMB}MB.`,
            );
            return;
        }

        imageFile.value = file;
        const reader = new FileReader();
        reader.onload = (e) => {
            imagePreview.value = e.target?.result as string;
        };
        reader.readAsDataURL(file);
    };

    const triggerImageInput = () => {
        imageInput.value?.click();
    };

    const resetImage = () => {
        imageFile.value = null;
        imagePreview.value = null;
        if (imageInput.value) {
            imageInput.value.value = '';
        }
    };

    const setImagePreview = (url: string | null) => {
        imagePreview.value = url;
    };

    return {
        imageFile,
        imagePreview,
        imageInput,
        handleImageSelect,
        triggerImageInput,
        resetImage,
        setImagePreview,
    };
}



