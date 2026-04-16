import type { LeadActivity } from '../types';
import { useI18n } from 'vue-i18n';

export function useLeadActivityFormatting() {
    const { t } = useI18n();

    const formatStatus = (status: string): string => {
        const keyMap: Record<string, string> = {
            'neu': 'new',
            'in_bearbeitung': 'in_progress',
            'converted': 'converted',
            'no_interest': 'no_interest',
            'bad_contact': 'bad_contact'
        };
        const key = keyMap[status] || status;
        return t(`leads.status.${key}`, status);
    };

    const formatPriority = (priority: string): string => {
        return t(`leads.priority.${priority}`, priority);
    };

    const formatActivityDescription = (activity: LeadActivity): string => {
        if (activity.type === 'status_changed' || activity.type === 'status_change') {
            const oldVal = activity.old_value ? formatStatus(activity.old_value) : '–';
            const newVal = activity.new_value ? formatStatus(activity.new_value) : '–';
            return t('leads.activity.status_change', { old: oldVal, new: newVal }, `Status geändert von ${oldVal} zu ${newVal}`);
        }

        if (activity.type === 'priority_changed' || activity.type === 'priority_change') {
            const oldVal = activity.old_value ? formatPriority(activity.old_value) : '–';
            const newVal = activity.new_value ? formatPriority(activity.new_value) : '–';
            return t('leads.activity.priority_change', { old: oldVal, new: newVal }, `Priorität geändert von ${oldVal} zu ${newVal}`);
        }

        if (activity.type === 'assignment' || activity.type === 'assigned') {
            if (activity.new_value) {
                // Assuming new_value might be a name or ID, but often it's "Assigned to X"
                return activity.new_value.startsWith('Assigned to') ? activity.new_value : `Zugewiesen an ${activity.new_value}`;
            }
            return t('leads.activity.assigned', 'Zugewiesen');
        }

        if (activity.type === 'file_uploaded') {
            return `Datei hochgeladen: ${activity.metadata?.filename || activity.new_value || 'Unbekannt'}`;
        }

        if (activity.type === 'note_updated' || activity.type === 'note_created') {
            return `Notiz aktualisiert/erstellt`;
        }

        if (activity.type === 'reminder_updated' || activity.type === 'reminder_created') {
            return `Erinnerung aktualisiert/erstellt`;
        }

        // Fallback for generic format
        if (activity.metadata && activity.metadata.description) {
            return activity.metadata.description;
        }

        if (activity.old_value || activity.new_value) {
            return `${activity.old_value || '–'} → ${activity.new_value || '–'}`;
        }

        return activity.type;
    };

    const formatActivityTypeLabel = (type: string): string => {
        const types: Record<string, string> = {
            'status_changed': t('common.labels.status', 'Status'),
            'status_change': t('common.labels.status', 'Status'),
            'priority_change': t('leads.priority.title', 'Priorität'),
            'priority_changed': t('leads.priority.title', 'Priorität'),
            'assigned': t('leads.activity.assigned', 'Zuweisung'),
            'assignment': t('leads.activity.assigned', 'Zuweisung'),
            'note_created': t('common.messages.info', 'Notiz'),
            'note_updated': t('common.messages.info', 'Notiz'),
            'created': t('common.buttons.create', 'Erstellt'),
            'file_uploaded': 'Datei',
            'reminder_updated': 'Erinnerung',
            'reminder_created': 'Erinnerung',
            'system': 'System',
        };
        return types[type] || type;
    };

    return { formatActivityDescription, formatActivityTypeLabel, formatStatus, formatPriority };
}
