<script setup lang="ts">
import type { LeadData } from '../types';
import { Mail, Phone, MapPin, Globe, Building2, ExternalLink, CheckCircle2 } from 'lucide-vue-next';
import { Card, CardContent, CardHeader, CardTitle } from '@/shared/components/ui/card';
import { Badge } from '@/shared/components/ui/badge';
import { Link } from '@inertiajs/vue3';

defineProps<{
    lead: LeadData;
}>();
</script>

<template>
    <Card
        class="overflow-hidden border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl shadow-sm">
        <CardHeader class="border-b border-border bg-muted/50 dark:bg-white/5 pb-3 h-14 flex items-center">
            <CardTitle
                class="flex items-center pt-6 gap-3 text-sm font-bold uppercase tracking-wider text-muted-foreground">
                <Building2 class="h-4 w-4" />
                Firmeninfos
            </CardTitle>
        </CardHeader>
        <CardContent class="pt-6 pb-6">
            <div class="space-y-6">
                <div class="space-y-1">
                    <p class="text-xs font-medium text-muted-foreground uppercase tracking-wider">Firma</p>
                    <div class="flex items-start justify-between gap-4">
                        <p class="text-lg font-bold text-foreground">{{ lead.company_name || '-' }}</p>
                        
                        <!-- Matched Customer Badge -->
                        <div v-if="lead.company?.is_customer && lead.company?.matched_customer_id" class="flex flex-col items-end gap-1">
                            <Badge variant="default" class="text-xs px-2 py-0.5 bg-green-100 text-green-800 border-green-200 whitespace-nowrap">
                                <CheckCircle2 class="mr-1 h-3 w-3" />
                                Bestehender Kunde
                            </Badge>
                            <Link :href="`/customers/${lead.company.matched_customer_id}`" class="text-xs text-primary hover:underline">
                                Kunde anzeigen →
                            </Link>
                        </div>
                    </div>
                </div>

                <div class="space-y-4">
                    <div class="flex items-center gap-3 text-sm text-foreground">
                        <Mail class="h-4 w-4 text-muted-foreground" />
                        <a v-if="lead.contact_email || lead.company?.email" :href="`mailto:${lead.contact_email || lead.company?.email}`"
                            class="hover:text-primary transition-colors">{{ lead.contact_email || lead.company?.email }}</a>
                        <span v-else>-</span>
                    </div>

                    <div class="flex items-center gap-3 text-sm text-foreground">
                        <Phone class="h-4 w-4 text-muted-foreground" />
                        <a v-if="lead.contact_phone || lead.company?.phone" :href="`tel:${lead.contact_phone || lead.company?.phone}`"
                            class="hover:text-primary transition-colors uppercase">{{ lead.contact_phone || lead.company?.phone }}</a>
                        <span v-else>-</span>
                    </div>

                    <div class="flex items-start gap-3 text-sm text-foreground">
                        <MapPin class="h-4 w-4 mt-0.5 text-muted-foreground" />
                        <div class="flex flex-col">
                            <span v-if="lead.company?.zip || lead.company?.city">
                                {{ lead.company?.zip }} {{ lead.company?.city }}
                            </span>
                            <span v-if="lead.company?.country_code">{{ lead.company?.country_code }}</span>
                            <span
                                v-if="!lead.company?.zip && !lead.company?.city && !lead.company?.country_code">-</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 text-sm text-foreground">
                        <Globe class="h-4 w-4 text-muted-foreground" />
                        <div class="flex items-center gap-1 min-w-0">
                            <a v-if="lead.website"
                                :href="lead.website.startsWith('http') ? lead.website : `https://${lead.website}`"
                                target="_blank" class="hover:text-primary transition-colors truncate">{{ lead.website
                                }}</a>
                            <span v-else>-</span>
                            <ExternalLink v-if="lead.website" class="h-3 w-3 text-muted-foreground shrink-0" />
                        </div>
                    </div>
                </div>
            </div>
        </CardContent>
    </Card>
</template>
