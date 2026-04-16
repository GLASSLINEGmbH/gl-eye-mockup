import { router, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import type { Workspace, WorkspaceContext } from '../Types/workspace';

export function useWorkspace() {
    const page = usePage();
    const switching = ref(false);

    const workspaceData = computed<WorkspaceContext>(() => {
        return (page.props.workspace as WorkspaceContext) || {
            active: null,
            available: [],
        };
    });

    const activeWorkspace = computed(() => workspaceData.value.active);
    const availableWorkspaces = computed(() => workspaceData.value.available);

    const switchWorkspace = async (workspace: Workspace) => {
        if (switching.value || workspace.id === activeWorkspace.value?.id) {
            return;
        }

        switching.value = true;

        router.post(
            '/workspace/switch',
            { workspace_id: workspace.id },
            {
                preserveState: false,
                preserveScroll: true,
                onFinish: () => {
                    switching.value = false;
                },
            }
        );
    };

    const getCountryFlag = (countryCode: string): string => {
        // Map country codes to flag emoji
        const flagMap: Record<string, string> = {
            DE: '🇩🇪',
            RO: '🇷🇴',
            FR: '🇫🇷',
            AT: '🇦🇹',
            IT: '🇮🇹',
            CZ: '🇨🇿',
            SK: '🇸🇰',
            LU: '🇱🇺',
            GE: '🇬🇪',
            RS: '🇷🇸',
            BG: '🇧🇬',
            BE: '🇧🇪',
            PL: '🇵🇱',
            RU: '🇷🇺',
        };
        return flagMap[countryCode] || '🌍';
    };

    return {
        activeWorkspace,
        availableWorkspaces,
        switching,
        switchWorkspace,
        getCountryFlag,
    };
}

