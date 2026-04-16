<template>
    <AppLayout :breadcrumbs="breadcrumbs">

        <Head
            :title="`${customer.display_name || customer.name || customer.company || t('customers.customer')} - ${t('common.details')}`" />

        <div class="flex flex-1 flex-col gap-8 px-4 py-8 sm:px-6 lg:px-8 xl:px-10 2xl:px-12 w-full max-w-none">
            <!-- Header Section -->
            <div
                class="relative overflow-hidden group border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl p-8 rounded-3xl shadow-xl shadow-zinc-900/5 dark:shadow-white/5 transition-all duration-500 hover:shadow-2xl">
                <!-- Status Accent Bar (Left) -->
                <div v-if="customer.map_colors?.length"
                    class="absolute left-0 top-0 bottom-0 w-1.5 flex flex-col z-10 overflow-hidden">
                    <div v-for="color in customer.map_colors" :key="color" class="flex-1 opacity-80" :class="[color === 'red' ? 'bg-red-500' :
                        color === 'green' ? 'bg-emerald-500' :
                            color === 'blue' ? 'bg-blue-500' :
                                color === 'yellow' ? 'bg-yellow-500' :
                                    color === 'orange' ? 'bg-orange-500' : 'bg-zinc-400']">
                    </div>
                </div>

                <div
                    class="absolute -top-12 -right-12 h-64 w-64 rounded-full bg-primary/5 blur-3xl transition-all duration-1000 group-hover:bg-primary/10">
                </div>

                <div class="relative flex flex-col gap-8 xl:flex-row xl:items-start xl:justify-between">
                    <div class="flex min-w-0 items-start gap-6">
                        <div class="relative group/avatar">
                            <div
                                class="absolute inset-0 bg-primary/20 rounded-2xl blur-xl group-hover/avatar:blur-2xl transition-all duration-500 opacity-0 group-hover/avatar:opacity-100">
                            </div>
                            <Avatar class="h-20 w-20 rounded-2xl border-2 border-white dark:border-zinc-800 shadow-xl">
                                <AvatarFallback
                                    class="bg-zinc-100 dark:bg-zinc-800 text-2xl font-bold text-zinc-900 dark:text-white">
                                    {{ initials }}
                                </AvatarFallback>
                            </Avatar>
                        </div>
                        <div class="min-w-0 space-y-2">
                            <h1
                                class="text-3xl font-black text-zinc-900 dark:text-white tracking-tight leading-none group-hover:text-primary transition-colors break-words">
                                {{ customer.display_name || customer.name || customer.company }}
                            </h1>
                            <div class="flex flex-col gap-3 xl:flex-row xl:flex-wrap xl:items-center xl:gap-4">
                                <p v-if="customer.email" class="text-sm font-medium text-zinc-500 dark:text-zinc-400 break-all">
                                    {{ customer.email }}
                                </p>
                                <div v-if="customer.map_colors?.length" class="flex flex-wrap gap-2">
                                    <div v-for="color in customer.map_colors" :key="color"
                                        class="flex items-center gap-1.5 px-3 py-1 rounded-full border bg-white/40 dark:bg-zinc-950/40 backdrop-blur-sm shadow-sm transition-all hover:scale-105"
                                        :class="[color === 'red' ? 'border-red-500/20 text-red-500' :
                                            color === 'green' ? 'border-emerald-500/20 text-emerald-500' :
                                                color === 'blue' ? 'border-blue-500/20 text-blue-500' :
                                                    color === 'yellow' ? 'border-yellow-500/20 text-yellow-500' :
                                                        color === 'orange' ? 'border-orange-500/20 text-orange-500' : 'border-zinc-500/20 text-zinc-500']">
                                        <div class="h-1.5 w-1.5 rounded-full animate-pulse"
                                            :class="[color === 'red' ? 'bg-red-500 shadow-[0_0_8px_rgba(239,68,68,0.5)]' :
                                                color === 'green' ? 'bg-emerald-500 shadow-[0_0_8px_rgba(16,185,129,0.5)]' :
                                                    color === 'blue' ? 'bg-blue-500 shadow-[0_0_8px_rgba(59,130,246,0.5)]' :
                                                        color === 'yellow' ? 'bg-yellow-500 shadow-[0_0_8px_rgba(234,179,8,0.5)]' :
                                                            color === 'orange' ? 'bg-orange-500 shadow-[0_0_8px_rgba(249,115,22,0.5)]' : 'bg-zinc-500']">
                                        </div>
                                        <span class="text-[10px] font-bold uppercase tracking-wider">
                                            {{ t(`maps.revenue.${color}`) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-3 xl:max-w-[42rem] xl:justify-end">
                        <Button variant="outline" @click="visitDialogOpen = true"
                            class="h-11 px-6 bg-white/50 dark:bg-zinc-800/50 border-zinc-200 dark:border-white/5 hover:bg-white dark:hover:bg-zinc-800 transition-all shadow-sm rounded-xl font-bold tracking-tight">
                            <Plus class="mr-2.5 h-4 w-4" />
                            {{ t('maps.actions.post_new_visit') || 'Neuer Besuch' }}
                        </Button>
                        <Button variant="outline" @click="handleEdit"
                            class="h-11 px-6 bg-white/50 dark:bg-zinc-800/50 border-zinc-200 dark:border-white/5 hover:bg-white dark:hover:bg-zinc-800 transition-all shadow-sm rounded-xl font-bold tracking-tight">
                            <Pencil class="mr-2.5 h-4 w-4" />
                            {{ t('common.edit') }}
                        </Button>
                        <Button variant="outline" @click="handleToggleStatus"
                            class="h-11 px-6 bg-white/50 dark:bg-zinc-800/50 border-zinc-200 dark:border-white/5 transition-all shadow-sm rounded-xl font-bold tracking-tight"
                            :class="customer.is_active
                                ? 'hover:bg-amber-50 dark:hover:bg-amber-500/10 hover:text-amber-600 dark:hover:text-amber-400 hover:border-amber-300 dark:hover:border-amber-500/30'
                                : 'hover:bg-emerald-50 dark:hover:bg-emerald-500/10 hover:text-emerald-600 dark:hover:text-emerald-400 hover:border-emerald-300 dark:hover:border-emerald-500/30'">
                            <Power class="mr-2.5 h-4 w-4" />
                            {{ customer.is_active ? t('customers.deactivate') : t('customers.activate') }}
                        </Button>
                        <Button variant="outline" @click="handleShowOnMap"
                            class="h-11 px-6 bg-white/50 dark:bg-zinc-800/50 border-zinc-200 dark:border-white/5 hover:bg-white dark:hover:bg-zinc-800 transition-all shadow-sm rounded-xl font-bold tracking-tight">
                            <Map class="mr-2.5 h-4 w-4" />
                            {{ t('maps.showOnMap') || 'Auf Karte zeigen' }}
                        </Button>
                    </div>
                </div>

                <!-- Quick Attributes Grid -->
                <div class="mt-10 grid grid-cols-1 gap-5 sm:grid-cols-2 2xl:grid-cols-4">
                    <div class="space-y-1.5 group/attr">
                        <p
                            class="text-[10px] font-black uppercase tracking-[0.15em] text-zinc-400 dark:text-zinc-500 group-hover/attr:text-primary transition-colors">
                            {{ t('customers.customerType') }}
                        </p>
                        <p class="text-sm font-bold text-zinc-800 dark:text-zinc-100 flex items-center gap-2">
                            <Users class="h-3.5 w-3.5 text-primary/40" />
                            {{ customer.customer_type?.name || '—' }}
                        </p>
                    </div>
                    <div class="space-y-1.5 group/attr">
                        <p
                            class="text-[10px] font-black uppercase tracking-[0.15em] text-zinc-400 dark:text-zinc-500 group-hover/attr:text-primary transition-colors">
                            {{ t('customers.industry') }}
                        </p>
                        <p
                            class="text-sm font-bold text-zinc-800 dark:text-zinc-100 flex items-center gap-2 text-right">
                            <Building2 class="h-3.5 w-3.5 text-primary/40" />
                            {{ customer.industry?.name || '—' }}
                        </p>
                    </div>
                    <div class="space-y-1.5 group/attr">
                        <p
                            class="text-[10px] font-black uppercase tracking-[0.15em] text-zinc-400 dark:text-zinc-500 group-hover/attr:text-primary transition-colors">
                            {{ t('customers.country') }}
                        </p>
                        <p class="text-sm font-bold text-zinc-800 dark:text-zinc-100 flex items-center gap-2">
                            <Globe class="h-3.5 w-3.5 text-primary/40" />
                            {{ customer.country?.name || '—' }}
                        </p>
                    </div>
                    <div class="space-y-1.5 group/attr">
                        <p
                            class="text-[10px] font-black uppercase tracking-[0.15em] text-zinc-400 dark:text-zinc-500 group-hover/attr:text-primary transition-colors">
                            {{ t('common.status') }}
                        </p>
                        <div class="flex items-center">
                            <Badge :variant="customer.is_active ? 'default' : 'secondary'"
                                class="font-black uppercase text-[10px] tracking-widest px-3 py-0.5 rounded-lg shadow-none">
                                {{ customer.status }}
                            </Badge>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Financial Metrics Grid -->
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-4">
                <!-- Revenue Card -->
                <Card
                    class="group overflow-hidden border-zinc-200/50 py-0 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl shadow-lg transition-all hover:shadow-2xl xl:col-span-1">
                    <CardHeader
                        class="px-6 pt-6 border-b border-zinc-200/50 dark:border-white/5 bg-white/20 dark:bg-zinc-800/20">
                        <div class="flex items-center justify-between">
                            <CardTitle class="text-[10px] font-black uppercase tracking-widest text-zinc-500">Umsatz
                            </CardTitle>
                            <TrendingUp class="h-4 w-4 text-emerald-500/60" />
                        </div>
                    </CardHeader>
                    <CardContent class="pb-6">
                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-1">
                                <p class="text-[10px] font-black text-zinc-400 uppercase tracking-widest">Aktuelles Jahr
                                </p>
                                <p class="text-2xl font-black text-zinc-900 dark:text-white tracking-tight">
                                    {{ formatCurrency(customer.revenue ?? 0) }}
                                </p>
                            </div>
                            <div class="space-y-1 text-right">
                                <p class="text-[10px] font-black text-zinc-400 uppercase tracking-widest">Gesamt</p>
                                <p class="text-xl font-bold text-zinc-500 dark:text-zinc-400 tracking-tight">
                                    {{ formatCurrency(customer.total_revenue ?? 0) }}
                                </p>
                            </div>
                        </div>
                    </CardContent>
                </Card>

                <!-- Volume Card -->
                <Card
                    class="group overflow-hidden border-zinc-200/50 py-0 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl shadow-lg transition-all hover:shadow-2xl xl:col-span-1">
                    <CardHeader
                        class="px-6 py-6 border-b border-zinc-200/50 dark:border-white/5 bg-white/20 dark:bg-zinc-800/20">
                        <div class="flex items-center justify-between">
                            <CardTitle class="text-[10px] font-black uppercase tracking-widest text-zinc-500">Angebot
                                Vol.
                            </CardTitle>
                            <Activity class="h-4 w-4 text-blue-500/60" />
                        </div>
                    </CardHeader>
                    <CardContent class="pb-6">
                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-1">
                                <p class="text-[10px] font-black text-zinc-400 uppercase tracking-widest">Aktuelles Jahr
                                </p>
                                <p class="text-2xl font-black text-zinc-900 dark:text-white tracking-tight">
                                    {{ formatCurrency(customer.offer_volume ?? 0) }}
                                </p>
                            </div>
                            <div class="space-y-1 text-right">
                                <p class="text-[10px] font-black text-zinc-400 uppercase tracking-widest">Gesamt</p>
                                <p class="text-xl font-bold text-zinc-500 dark:text-zinc-400 tracking-tight">
                                    {{ formatCurrency(customer.total_offer_volume ?? 0) }}
                                </p>
                            </div>
                        </div>
                    </CardContent>
                </Card>

                <!-- Workspace Card -->
                <Card
                    class="group overflow-hidden py-0 border-indigo-200/30 dark:border-indigo-500/20 bg-indigo-50/20 dark:bg-indigo-500/[0.02] backdrop-blur-xl shadow-lg md:col-span-2 xl:col-span-2">
                    <CardHeader
                        class="px-6 py-6 border-b border-indigo-200/50 dark:border-indigo-500/10 bg-indigo-50/50 dark:bg-indigo-500/5">
                        <div class="flex items-center justify-between">
                            <CardTitle class="text-[10px] font-black uppercase tracking-widest text-indigo-500">
                                Zuständiger Workspace
                            </CardTitle>
                            <MapPin class="h-4 w-4 text-indigo-500/60" />
                        </div>
                    </CardHeader>
                    <CardContent class="pb-6">
                        <div class="space-y-1.5">
                            <p class="text-[10px] font-black text-indigo-400 uppercase tracking-widest">Region /
                                Niederlassung</p>
                            <div class="flex items-center gap-3">
                                <div
                                    class="h-10 w-10 rounded-xl bg-indigo-500/10 dark:bg-indigo-500/20 flex items-center justify-center">
                                    <MapPin class="h-5 w-5 text-indigo-500" />
                                </div>
                                <div class="flex flex-col">
                                    <p
                                        class="text-xl font-black text-indigo-900 dark:text-indigo-100 tracking-tight leading-tight">
                                        {{ customer.region || '—' }}
                                    </p>
                                    <p v-if="customer.workspace"
                                        class="text-[10px] font-bold text-indigo-500/80 uppercase tracking-wider">
                                        {{ customer.workspace.name }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </CardContent>
                </Card>
            </div>

            <!-- Detailed Information Grid -->
            <div class="grid grid-cols-1 gap-8 xl:grid-cols-12">
                <!-- Contact Card -->
                <Card
                    class="overflow-hidden border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl shadow-lg transition-all hover:shadow-2xl py-0 xl:col-span-4">
                    <CardHeader
                        class="border-b border-zinc-200 dark:border-white/5 bg-zinc-50/30 dark:bg-white/[0.02] px-8 py-6">
                        <CardTitle
                            class="flex items-center gap-3.5 text-xs font-black uppercase tracking-[0.2em] text-zinc-500">
                            <Mail class="h-4 w-4 text-primary/50" />
                            {{ t('customers.contactInformation') }}
                        </CardTitle>
                    </CardHeader>
                    <CardContent class="p-8">
                        <div class="grid gap-6">
                            <div
                                class="flex justify-between items-center group/item p-3 rounded-2xl hover:bg-zinc-100/50 dark:hover:bg-white/[0.02] transition-colors">
                                <div class="space-y-1">
                                    <span
                                        class="text-[10px] font-black text-zinc-400 uppercase tracking-widest group-hover/item:text-primary transition-colors">{{
                                            t('customers.email') }}</span>
                                    <div class="block">
                                        <a v-if="customer.email" :href="`mailto:${customer.email}`"
                                            class="text-sm font-bold text-zinc-900 dark:text-white hover:text-primary transition-colors">
                                            {{ customer.email }}
                                        </a>
                                        <span v-else class="text-sm font-bold text-zinc-400">N/A</span>
                                    </div>
                                </div>
                                <Mail class="h-5 w-5 text-zinc-200 dark:text-zinc-800" />
                            </div>
                            <div
                                class="flex justify-between items-center group/item p-3 rounded-2xl hover:bg-zinc-100/50 dark:hover:bg-white/[0.02] transition-colors">
                                <div class="space-y-1">
                                    <span
                                        class="text-[10px] font-black text-zinc-400 uppercase tracking-widest group-hover/item:text-primary transition-colors">{{
                                            t('customers.phone') }}</span>
                                    <div class="block">
                                        <a v-if="customer.phone" :href="`tel:${customer.phone}`"
                                            class="text-sm font-bold text-zinc-900 dark:text-white hover:text-primary transition-colors">
                                            {{ customer.phone }}
                                        </a>
                                        <span v-else class="text-sm font-bold text-zinc-400">N/A</span>
                                    </div>
                                </div>
                                <Phone class="h-5 w-5 text-zinc-200 dark:text-zinc-800" />
                            </div>
                            <div
                                class="flex justify-between items-center group/item p-3 rounded-2xl hover:bg-zinc-100/50 dark:hover:bg-white/[0.02] transition-colors">
                                <div class="space-y-1">
                                    <span
                                        class="text-[10px] font-black text-zinc-400 uppercase tracking-widest group-hover/item:text-primary transition-colors">{{
                                            t('customers.website') }}</span>
                                    <div class="block">
                                        <a v-if="customer.website" :href="customer.website" target="_blank"
                                            class="text-sm font-bold text-primary hover:underline flex items-center gap-1.5">
                                            {{ customer.website.replace(/^https?:\/\//, '') }}
                                            <ExternalLink class="h-3.5 w-3.5" />
                                        </a>
                                        <span v-else class="text-sm font-bold text-zinc-400">N/A</span>
                                    </div>
                                </div>
                                <Globe class="h-5 w-5 text-zinc-200 dark:text-zinc-800" />
                            </div>
                        </div>
                    </CardContent>
                </Card>

                <!-- Address Card -->
                <Card
                    class="overflow-hidden border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl shadow-lg transition-all hover:shadow-2xl py-0 group/address xl:col-span-4">
                    <CardHeader
                        class="border-b border-zinc-200 dark:border-white/5 bg-zinc-50/30 dark:bg-white/[0.02] px-8 py-6">
                        <CardTitle
                            class="flex items-center gap-3.5 text-xs font-black uppercase tracking-[0.2em] text-zinc-500">
                            <MapPin class="h-4 w-4 text-primary/50" />
                            {{ t('customers.address') }}
                        </CardTitle>
                    </CardHeader>
                    <CardContent class="p-8">
                        <div class="space-y-8">
                            <div class="relative">
                                <div
                                    class="absolute -left-4 top-0 bottom-0 w-0.5 bg-primary/10 group-hover/address:bg-primary/30 transition-colors">
                                </div>
                                <div class="space-y-1">
                                    <p class="text-[10px] font-black text-zinc-400 uppercase tracking-widest">{{
                                        t('customers.sections.address.street') }}</p>
                                    <p class="text-xl font-black text-zinc-900 dark:text-white leading-tight">
                                        {{ defaultAddress?.street || 'N/A' }}
                                    </p>
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-8">
                                <div class="space-y-1">
                                    <p class="text-[10px] font-black text-zinc-400 uppercase tracking-widest">{{
                                        t('customers.sections.address.city') }}</p>
                                    <p class="text-lg font-bold text-zinc-800 dark:text-zinc-100">
                                        {{ [defaultAddress?.postal_code, defaultAddress?.city].filter(Boolean).join(' ')
                                            || 'N/A' }}
                                    </p>
                                </div>
                                <div class="space-y-1">
                                    <p class="text-[10px] font-black text-zinc-400 uppercase tracking-widest">{{
                                        t('customers.country') }}</p>
                                    <p
                                        class="text-lg font-bold text-zinc-800 dark:text-zinc-100 flex items-center gap-2">
                                        <Globe class="h-4 w-4 text-primary/30" />
                                        {{ customer.address_country || customer.country?.name || 'N/A' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </CardContent>
                </Card>

                <!-- Business Info -->
                <Card
                    class="overflow-hidden border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl shadow-lg transition-all hover:shadow-2xl py-0 xl:col-span-4">
                    <CardHeader
                        class="border-b border-zinc-200 dark:border-white/5 bg-zinc-50/30 dark:bg-white/[0.02] px-8 py-6">
                        <CardTitle
                            class="flex items-center gap-3.5 text-xs font-black uppercase tracking-[0.2em] text-zinc-500">
                            <Building2 class="h-4 w-4 text-primary/50" />
                            {{ t('customers.businessInformation') }}
                        </CardTitle>
                    </CardHeader>
                    <CardContent class="p-8">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div v-if="customer.tax_number"
                                class="p-4 rounded-2xl bg-zinc-100/50 dark:bg-white/[0.02] border border-zinc-200/50 dark:border-white/5">
                                <p class="text-[10px] font-black text-zinc-400 uppercase tracking-widest mb-1.5">{{
                                    t('customers.taxNumber') }}</p>
                                <p class="font-mono text-sm font-bold text-zinc-900 dark:text-white">{{
                                    customer.tax_number }}</p>
                            </div>
                            <div v-if="customer.vat_number"
                                class="p-4 rounded-2xl bg-zinc-100/50 dark:bg-white/[0.02] border border-zinc-200/50 dark:border-white/5">
                                <p class="text-[10px] font-black text-zinc-400 uppercase tracking-widest mb-1.5">{{
                                    t('customers.vatNumber') }}</p>
                                <p class="font-mono text-sm font-bold text-zinc-900 dark:text-white">{{
                                    customer.vat_number }}</p>
                            </div>
                            <div v-if="customer.vat_id_number"
                                class="md:col-span-2 p-4 rounded-2xl bg-primary/5 border border-primary/20">
                                <p class="text-[10px] font-black text-primary/60 uppercase tracking-widest mb-1.5">{{
                                    t('customers.vatIdNumber') }}</p>
                                <p class="font-mono text-sm font-black text-zinc-900 dark:text-primary tracking-wider">
                                    {{ customer.vat_id_number }}</p>
                            </div>
                            <div v-if="!customer.tax_number && !customer.vat_number && !customer.vat_id_number"
                                class="md:col-span-2 flex flex-col items-center justify-center py-6 text-center">
                                <Building2 class="h-10 w-10 text-zinc-200 dark:text-zinc-800 mb-3" />
                                <span class="text-sm font-bold text-zinc-400 italic">No tax/VAT info provided</span>
                            </div>
                        </div>
                    </CardContent>
                </Card>

                <!-- Terms & Discounts -->
                <Card
                    class="relative overflow-hidden border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl shadow-lg shadow-primary/5 transition-all hover:shadow-2xl hover:shadow-primary/10 py-0 xl:col-span-12">
                    <div class="absolute left-0 top-0 bottom-0 w-1.5 bg-primary/80"></div>

                    <CardHeader
                        class="border-b border-zinc-200 dark:border-white/5 bg-zinc-50/30 dark:bg-white/[0.02] px-8 py-6 pl-10">
                        <CardTitle
                            class="flex items-center gap-3.5 text-xs font-black uppercase tracking-[0.2em] text-zinc-500">
                            <CreditCard class="h-4 w-4 text-primary/50" />
                            {{ t('customers.sections.paymentTerms.title') }}
                        </CardTitle>
                    </CardHeader>
                    <CardContent class="p-8 pl-10">
                        <div class="grid gap-6 xl:grid-cols-[minmax(0,1.3fr)_minmax(22rem,0.9fr)]">
                            <div class="space-y-2">
                                <div
                                    class="flex items-center justify-between gap-4 p-3 rounded-xl hover:bg-zinc-100/50 dark:hover:bg-white/[0.02] transition-colors group/term">
                                <span
                                    class="text-xs font-black text-zinc-400 uppercase tracking-widest group-hover/term:text-primary transition-colors">{{
                                        t('customers.paymentTerms') }}</span>
                                <span class="text-sm font-bold text-zinc-800 dark:text-zinc-100 text-right">{{
                                    paymentTermName || 'N/A' }}</span>
                                </div>
                                <div
                                    class="flex items-center justify-between gap-4 p-3 rounded-xl hover:bg-zinc-100/50 dark:hover:bg-white/[0.02] transition-colors group/term">
                                <span
                                    class="text-xs font-black text-zinc-400 uppercase tracking-widest group-hover/term:text-primary transition-colors">{{
                                        t('customers.deliveryTerms') }}</span>
                                <span class="text-sm font-bold text-zinc-800 dark:text-zinc-100 text-right">{{
                                    deliveryTermName || 'N/A' }}</span>
                                </div>
                                <div
                                    class="flex items-center justify-between gap-4 p-3 rounded-xl hover:bg-zinc-100/50 dark:hover:bg-white/[0.02] transition-colors group/term">
                                <span
                                    class="text-xs font-black text-zinc-400 uppercase tracking-widest group-hover/term:text-primary transition-colors">{{
                                        t('customers.shippingMethod') }}</span>
                                <span class="text-sm font-bold text-zinc-800 dark:text-zinc-100 text-right">{{
                                    shippingMethodName || 'N/A' }}</span>
                                </div>
                            </div>

                            <div class="border-t border-zinc-200 dark:border-white/5 pt-6 xl:border-t-0 xl:border-l xl:pl-8 xl:pt-0">
                                <div class="p-3">
                                    <p class="text-xs font-black text-zinc-400 uppercase tracking-[0.2em] mb-4">{{
                                        t('customers.discounts') }}</p>
                                    <div v-if="customer.discounts && customer.discounts.length > 0"
                                        class="flex flex-wrap gap-3">
                                        <div v-for="(discount, index) in customer.discounts" :key="index"
                                            class="flex items-center gap-3 px-4 py-2.5 rounded-2xl bg-primary/5 border border-primary/20 hover:scale-105 transition-transform duration-300">
                                            <Percent class="h-3.5 w-3.5 text-primary" />
                                            <div class="flex flex-col">
                                                <span class="text-sm font-black text-primary leading-none">{{
                                                    discount }}%</span>
                                                <span
                                                    class="text-[9px] font-black text-zinc-400 uppercase tracking-wider mt-0.5">Rabatt #{{ index + 1 }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div v-else
                                        class="text-center py-4 bg-zinc-50 dark:bg-zinc-800/20 rounded-2xl border border-dashed border-zinc-200 dark:border-white/5">
                                        <span class="text-xs font-bold text-zinc-400 italic">N/A</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </CardContent>
                </Card>
            </div>

            <!-- Notes Lower Section -->
            <div v-if="customer.notes || customer.message" class="grid gap-8 xl:grid-cols-2">
                <Card v-if="customer.notes"
                    class="overflow-hidden border-zinc-200/50 dark:border-white/5 bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl shadow-lg py-0">
                    <CardHeader
                        class="border-b border-zinc-200 dark:border-white/5 bg-zinc-50/30 dark:bg-white/[0.02] px-8 py-5">
                        <CardTitle
                            class="flex items-center gap-3.5 text-xs font-black uppercase tracking-[0.2em] text-zinc-500">
                            <FileText class="h-4 w-4 text-primary/50" />
                            {{ t('customers.notes') }}
                        </CardTitle>
                    </CardHeader>
                    <CardContent class="p-8">
                        <p
                            class="text-sm font-medium text-zinc-600 dark:text-zinc-300 whitespace-pre-wrap leading-relaxed">
                            {{ customer.notes }}</p>
                    </CardContent>
                </Card>

                <Card v-if="customer.message"
                    class="overflow-hidden border-amber-200/30 dark:border-amber-500/20 bg-amber-50/20 dark:bg-amber-500/[0.02] backdrop-blur-xl shadow-lg py-0">
                    <CardHeader
                        class="border-b border-amber-200/50 dark:border-amber-500/10 bg-amber-50/50 dark:bg-amber-500/5 px-8 py-5">
                        <CardTitle
                            class="flex items-center gap-3.5 text-xs font-black uppercase tracking-[0.2em] text-amber-600">
                            <MessageSquare class="h-4 w-4 text-amber-500/50" />
                            {{ t('customers.message') }}
                        </CardTitle>
                    </CardHeader>
                    <CardContent class="p-8">
                        <p
                            class="text-sm font-medium text-amber-800 dark:text-amber-200 whitespace-pre-wrap leading-relaxed italic">
                            {{ customer.message }}
                        </p>
                    </CardContent>
                </Card>
            </div>
        </div>
        
         <!-- Visit Dialog -->
        <CustomerVisitDialog 
            :open="visitDialogOpen" 
            :customer="customer"
            :industries="availableIndustries"
            :users="users"
            @update:open="visitDialogOpen = $event" 
            @success="visitDialogOpen = false" 
        />
    </AppLayout>
</template>

<script setup lang="ts">
import { computed, ref } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { Card, CardContent, CardHeader, CardTitle } from '@/shared/components/ui/card';
import { Button } from '@/shared/components/ui/button';
import { Badge } from '@/shared/components/ui/badge';
import { Avatar, AvatarFallback } from '@/shared/components/ui/avatar';
import { Separator } from '@/shared/components/ui/separator';
import {
    Mail,
    Phone,
    Globe,
    MapPin,
    Building2,
    FileText,
    MessageSquare,
    Percent,
    Pencil,
    ExternalLink,
    CreditCard,
    Users,
    TrendingUp,
    Activity,
    Map,
    Plus,
    Power,
} from 'lucide-vue-next';
import { index as mapsIndex } from '@/actions/Src/Presentation/MapsManagement/Controllers/MapController';
import { index as customersIndex, edit as customersEdit, toggleStatus } from '@/actions/Src/Presentation/CustomersManagement/Controllers/CustomerController';
import { formatCurrency } from '@/shared/lib/formatters';
import { useI18n } from 'vue-i18n';
import CustomerVisitDialog from '@/Customers/Components/CustomerVisitDialog.vue';
import type { Customer, CustomerAddress, ReferenceDataType, Industry } from '@/Customers/Types';

interface Props {
    customer: Customer;
    availablePaymentTerms?: ReferenceDataType[];
    availableDeliveryTerms?: ReferenceDataType[];
    availableShippingMethods?: ReferenceDataType[];
    users?: { id: number; name: string }[];
    availableIndustries?: Industry[];
}

const { t } = useI18n();
const props = defineProps<Props>();

const visitDialogOpen = ref(false);

const breadcrumbs = [
    { label: t('common.home'), href: '/', title: 'Home' },
    { label: t('customers.title'), href: customersIndex().url, title: 'Customers' },
    { label: t('common.view'), href: '#', title: 'View Customer' },
];

const initials = computed(() => {
    const name = props.customer.name || '';
    const company = props.customer.company || '';

    if (name) {
        const parts = name.split(' ');
        return parts.length > 1
            ? `${parts[0][0]}${parts[1][0]}`.toUpperCase()
            : name.substring(0, 2).toUpperCase();
    }

    if (company) {
        return company.substring(0, 2).toUpperCase();
    }

    return 'CU';
});

const defaultAddress = computed((): CustomerAddress | undefined => {
    return props.customer.addresses?.find(a => a.is_default);
});

// Lookup names for reference data
const paymentTermName = computed(() => {
    return props.customer.payment_term || 'N/A';
});

const deliveryTermName = computed(() => {
    return props.customer.delivery_term || 'N/A';
});

const shippingMethodName = computed(() => {
    return props.customer.shipping_method || 'N/A';
});

const handleEdit = () => {
    router.visit(customersEdit(props.customer.id).url);
};

const handleShowOnMap = () => {
    const searchTerm = props.customer.name || props.customer.company || '';
    if (searchTerm) {
        window.open(`${mapsIndex().url}?search=${encodeURIComponent(searchTerm)}`, '_blank');
    }
};

const handleToggleStatus = () => {
    const route = toggleStatus(props.customer.id);
    router.post(route.url, {}, {
        preserveScroll: true,
    });
};
</script>
