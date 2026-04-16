<script setup lang="ts">
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuItem,
    SidebarMenuButton,
    SidebarGroup,
    SidebarGroupLabel,
    SidebarGroupContent,
    SidebarProps,
    SidebarSeparator,
    useSidebar,
} from '@/shared/components/ui/sidebar';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuTrigger,
} from '@/shared/components/ui/dropdown-menu';
import { Avatar, AvatarFallback, AvatarImage } from '@/shared/components/ui/avatar';
import { Link, usePage } from '@inertiajs/vue3';
import { LayoutDashboard, Users, UsersRound, Contact, Package, DollarSign, FileText, Plus, Target, Map, BarChart, PackageCheck, Bug, CalendarDays, Sparkles } from 'lucide-vue-next';
import { useI18n } from 'vue-i18n';
import WorkspaceSelector from '@/Workspace/Components/WorkspaceSelector.vue';
import UserButton from '@/shared/components/UserButton.vue';
import LocaleSwitcher from '@/shared/components/LocaleSwitcher.vue';
import SidebarSupportButton from '@/shared/components/SidebarSupportButton.vue';
import { AppPageProps } from '@/types';

// Actions
import { index as usersIndex } from '@/actions/Src/Presentation/UsersManagement/Controllers/UserController';
import { index as rolesIndex } from '@/actions/Src/Presentation/AuthorizationManagement/Controllers/RoleController';
import { index as customersIndex } from '@/actions/Src/Presentation/CustomersManagement/Controllers/CustomerController';
import { index as leadsIndex } from '@/actions/Src/Presentation/LeadsManagement/Controllers/LeadsController';
import { index as contactPartnersIndex } from '@/actions/Src/Presentation/ContactPartnersManagement/Controllers/ContactPartnerController';
import { index as catalogIndex } from '@/actions/Src/Presentation/CatalogManagement/Controllers/CatalogController';
import { index as pricingIndex } from '@/actions/Src/Presentation/PricingManagement/Controllers/PricingController';
import { index as mapsIndex } from '@/actions/Src/Presentation/MapsManagement/Controllers/MapController';
import { index as offersIndex, create as createOffer } from '@/actions/Src/Presentation/OfferManagement/Controllers/OfferController';
import { index as analyticsIndex } from '@/actions/Src/Presentation/AnalyticsManagement/Controllers/AnalyticsDashboardController';
import { index as termsPackagesIndex } from '@/actions/Src/Presentation/TermsPackagesManagement/Controllers/TermsPackageController';
import { index as errorLogsIndex } from '@/actions/Src/Presentation/ErrorLogsManagement/Controllers/ErrorLogController';
import { index as calendarIndex } from '@/actions/Src/Presentation/CalendarManagement/Controllers/CalendarEventController';

const props = defineProps<SidebarProps>();
const { state } = useSidebar();
const { t } = useI18n();
const page = usePage<AppPageProps>();
</script>

<template>
    <Sidebar v-bind="props" collapsible="icon">
        <SidebarHeader>
            <SidebarMenu class="gap-2">
                <!-- Logo -->
                <SidebarMenuItem>
                    <SidebarMenuButton class="hover:bg-transparent active:bg-transparent" as-child>
                        <Link href="/dashboard" class="flex items-center justify-center gap-2 p-2">
                            <Avatar class="w-36">
                                <AvatarImage :src="state === 'expanded'
                                    ? '/images/glassline-logo-white.svg'
                                    : ''
                                    " alt="Glassline logo" />
                                <AvatarFallback class="bg-transparent text-white">
                                    GL
                                </AvatarFallback>
                            </Avatar>
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>

                <!-- Workspace Selector -->
                <SidebarMenuItem>
                    <WorkspaceSelector />
                </SidebarMenuItem>
            </SidebarMenu>
            <SidebarSeparator class="mx-0" />
        </SidebarHeader>

        <SidebarContent>
            <!-- New Offer Dropdown Button -->
            <SidebarGroup v-if="page.props.auth.can['offers.view-any'] || page.props.auth.can['offers.create']"
                class="py-0">
                <SidebarGroupContent>
                    <SidebarMenu class="group-data-[state=collapsed]:items-center">
                        <SidebarMenuItem>
                            <DropdownMenu>
                                <DropdownMenuTrigger as-child>
                                    <SidebarMenuButton
                                        class="bg-primary text-primary-foreground hover:bg-primary/90 hover:text-primary-foreground active:bg-primary/90 active:text-primary-foreground">
                                        <Plus class="size-4" />
                                        <span>{{ t('common.navigation.newOffer') }}</span>
                                    </SidebarMenuButton>
                                </DropdownMenuTrigger>
                                <DropdownMenuContent class="min-w-56 rounded-lg" align="start"
                                    side="right" :side-offset="8">
                                    <DropdownMenuItem as-child class="cursor-pointer">
                                        <Link :href="createOffer().url" class="flex w-full items-center gap-2">
                                            <Plus class="size-4" />
                                            <span>{{ t('offers.create') }}</span>
                                        </Link>
                                    </DropdownMenuItem>
                                    <DropdownMenuItem as-child class="cursor-pointer">
                                        <Link :href="offersIndex().url" class="flex w-full items-center gap-2">
                                            <FileText class="size-4" />
                                            <span>{{ t('offers.existing') }}</span>
                                        </Link>
                                    </DropdownMenuItem>
                                </DropdownMenuContent>
                            </DropdownMenu>
                        </SidebarMenuItem>
                    </SidebarMenu>
                </SidebarGroupContent>
            </SidebarGroup>

            <SidebarGroup>
                <SidebarGroupLabel>{{ t('common.navigation.main') }}</SidebarGroupLabel>

                <SidebarGroupContent>
                    <SidebarMenu class="group-data-[state=collapsed]:items-center ">
                        <!-- Dashboard -->
                        <SidebarMenuItem>
                            <SidebarMenuButton as-child>
                                <Link href="/dashboard">
                                    <LayoutDashboard class="h-4 w-4" />
                                    <span>{{ t('common.navigation.dashboard') }}</span>
                                </Link>
                            </SidebarMenuButton>
                        </SidebarMenuItem>

                        <SidebarMenuItem>
                            <SidebarMenuButton as-child>
                                <Link href="/ai-assistant">
                                    <Sparkles class="h-4 w-4" />
                                    <span>{{ t('common.navigation.aiCopilot') }}</span>
                                </Link>
                            </SidebarMenuButton>
                        </SidebarMenuItem>

                        <!-- Customers -->
                        <SidebarMenuItem v-if="page.props.auth.can['customers.view-any']">
                            <SidebarMenuButton as-child>
                                <Link :href="customersIndex().url">
                                    <UsersRound class="h-4 w-4" />
                                    <span>{{ t('common.navigation.customers') }}</span>
                                </Link>
                            </SidebarMenuButton>
                        </SidebarMenuItem>

                        <!-- Maps -->
                        <SidebarMenuItem v-if="page.props.auth.can['maps.view-any']">
                            <SidebarMenuButton as-child>
                                <Link :href="mapsIndex().url">
                                    <Map class="h-4 w-4" />
                                    <span>{{ t('common.navigation.maps') }}</span>
                                </Link>
                            </SidebarMenuButton>
                        </SidebarMenuItem>

                        <!-- Leads -->
                        <SidebarMenuItem v-if="page.props.auth.can['leads.view-any']">
                            <SidebarMenuButton as-child>
                                <Link :href="leadsIndex().url">
                                    <Target class="h-4 w-4" />
                                    <span>{{ t('common.navigation.leads') }}</span>
                                </Link>
                            </SidebarMenuButton>
                        </SidebarMenuItem>

                        <!-- Calendar -->
                        <SidebarMenuItem>
                            <SidebarMenuButton as-child>
                                <Link :href="calendarIndex().url">
                                    <CalendarDays class="h-4 w-4" />
                                    <span>{{ t('common.navigation.calendar') }}</span>
                                </Link>
                            </SidebarMenuButton>
                        </SidebarMenuItem>

                        <!-- Catalog -->
                        <SidebarMenuItem v-if="page.props.auth.can['catalog.view-any']">
                            <SidebarMenuButton as-child>
                                <Link :href="catalogIndex().url">
                                    <Package class="h-4 w-4" />
                                    <span>{{ t('common.navigation.catalog') }}</span>
                                </Link>
                            </SidebarMenuButton>
                        </SidebarMenuItem>

                        <!-- Offer Overview -->
                        <SidebarMenuItem v-if="page.props.auth.can['offers.view-any']">
                            <SidebarMenuButton as-child>
                                <Link :href="offersIndex().url">
                                    <FileText class="h-4 w-4" />
                                    <span>{{ t('common.navigation.offerOverview') }}</span>
                                </Link>
                            </SidebarMenuButton>
                        </SidebarMenuItem>
                    </SidebarMenu>
                </SidebarGroupContent>
            </SidebarGroup>

            <SidebarGroup v-if="page.props.auth.can['users.view-any'] || page.props.auth.can['roles.view-any'] || page.props.auth.can['contact-partners.view-any'] || page.props.auth.can['catalog.manage-pricing'] || page.props.auth.can['terms-packages.view-any'] || page.props.auth.can['error-logs.view-any']">
                <SidebarGroupLabel>{{ t('common.navigation.general') }}</SidebarGroupLabel>
                <SidebarGroupContent>
                    <SidebarMenu class="group-data-[state=collapsed]:items-center">
                        <!-- Users -->
                        <SidebarMenuItem v-if="page.props.auth.can['users.view-any']">
                            <SidebarMenuButton as-child>
                                <Link :href="usersIndex().url">
                                    <Users class="h-4 w-4" />
                                    <span>{{ t('common.navigation.users') }}</span>
                                </Link>
                            </SidebarMenuButton>
                        </SidebarMenuItem>

                        <!-- Roles -->
                        <SidebarMenuItem v-if="page.props.auth.can['roles.view-any']">
                            <SidebarMenuButton as-child>
                                <Link :href="rolesIndex().url">
                                    <Target class="h-4 w-4" />
                                    <span>{{ t('common.navigation.roles') }}</span>
                                </Link>
                            </SidebarMenuButton>
                        </SidebarMenuItem>

                        <!-- Contact Partners -->
                        <SidebarMenuItem v-if="page.props.auth.can['contact-partners.view-any']">
                            <SidebarMenuButton as-child>
                                <Link :href="contactPartnersIndex().url">
                                    <Contact class="h-4 w-4" />
                                    <span>{{ t('common.navigation.contactPartners') }}</span>
                                </Link>
                            </SidebarMenuButton>
                        </SidebarMenuItem>



                        <!-- Pricing -->
                        <SidebarMenuItem v-if="page.props.auth.can['catalog.manage-pricing']">
                            <SidebarMenuButton as-child>
                                <Link :href="pricingIndex().url">
                                    <DollarSign class="h-4 w-4" />
                                    <span>{{ t('common.navigation.pricing') }}</span>
                                </Link>
                            </SidebarMenuButton>
                        </SidebarMenuItem>

                        <!-- Terms Packages -->
                        <SidebarMenuItem v-if="page.props.auth.can['terms-packages.view-any']">
                            <SidebarMenuButton as-child>
                                <Link :href="termsPackagesIndex().url">
                                    <PackageCheck class="h-4 w-4" />
                                    <span>{{ t('common.navigation.termsPackages') }}</span>
                                </Link>
                            </SidebarMenuButton>
                        </SidebarMenuItem>

                        <!-- Error Logs (Super Admin Only) -->
                        <SidebarMenuItem v-if="page.props.auth.can['error-logs.view-any']">
                            <SidebarMenuButton as-child>
                                <Link :href="errorLogsIndex().url">
                                    <Bug class="h-4 w-4" />
                                    <span>{{ t('common.navigation.errorLogs') }}</span>
                                </Link>
                            </SidebarMenuButton>
                        </SidebarMenuItem>

                    </SidebarMenu>
                </SidebarGroupContent>
            </SidebarGroup>
        </SidebarContent>

        <SidebarFooter class="gap-2">
            <SidebarSupportButton />
            <UserButton />
        </SidebarFooter>
    </Sidebar>
</template>
