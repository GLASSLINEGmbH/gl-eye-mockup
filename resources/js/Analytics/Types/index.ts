export interface KpiCardData {
    label: string;
    displayLabel?: string;
    value: number | string;
    trend: 'up' | 'down' | 'neutral';
    trendValue?: string;
    icon?: any;
    description?: string;
    helperText?: string;
}

export type GoalMetricId =
    | 'totalVisits'
    | 'customerVisits'
    | 'leadVisits'
    | 'protocolsCompleted'
    | 'boxesDistributed'
    | 'on_site_visit'
    | 'telephone'
    | 'email'
    | 'online_meeting'
    | 'other';

export interface GoalConfig {
    id: string;
    metricId: GoalMetricId;
    target: number;
}

export interface DateRange {
    start: string;
    end: string;
    preset: '7' | '30' | '90' | '180' | 'custom';
}

export interface SellerPerformance {
    userId: number;
    userName: string;
    totalVisits: number;
    uniqueLocations: number;
    boxesDistributed: number;
    noteCompletionRate: number;
    customerVisits: number;
    leadVisits: number;
    onSiteVisits: number;
    telephoneCalls: number;
    emailInteractions: number;
    onlineMeetings: number;
    otherInteractions: number;
    visitFrequency: number;
    conversionRate: number;
    lastVisitDate: string | null;
    territoryCoverage: number;
    participatedVisits: number;
}

export interface VisitTrendData {
    date: string;
    visits: number;
}

export interface VisitTypeDistribution {
    type: string;
    count: number;
    percentage: number;
}

export interface IndustryBreakdown {
    industry: string;
    count: number;
    percentage: number;
}

export interface IndustryEngagement {
    industry: string;
    visits: number;
    revenue: number;
}

export interface BoxRoi {
    boxTypeDistribution: { type: string; count: number }[];
    conversionWithBox: number;
    conversionWithoutBox: number;
}

export interface NeglectedAccount {
    id: number;
    name: string;
    total_revenue: number;
    last_visit_date: string | null;
    days_since_last_visit: number | null;
}

export interface MapHeatPoint {
    visitable_id: number;
    visitable_type: 'customer' | 'lead';
    lat: number;
    lng: number;
    intensity: number;
    visit_count: number;
    assigned_user_name?: string;
}

export interface MapsAnalyticsData {
    kpiCards: KpiCardData[];
    chartData: {
        visitTrends: VisitTrendData[];
        visitTypeDistribution: VisitTypeDistribution[];
        industryBreakdown: IndustryBreakdown[];
        boxRoi: BoxRoi;
        industryEngagement: IndustryEngagement[];
    };
    tableData: {
        leaderboard: SellerPerformance[];
        internalLeaderboard?: SellerPerformance[];
        externalLeaderboard?: SellerPerformance[];
        neglectedAccounts: NeglectedAccount[];
    };
    mapData: MapHeatPoint[];
}

export interface AnalyticsOverviewData {
    maps?: {
        kpiCards: KpiCardData[];
    };
    // Future: customers, offers, etc.
}

// Offers Analytics Types

export interface OfferPerformer {
    userId: number;
    userName: string;
    offerCount: number;
    acceptedCount: number;
    totalRevenue: number;
    winRate: number;
}

export interface OfferSummary {
    id: number;
    offerNo: string;
    customerName: string;
    status: string;
    statusLabel: string;
    salesStage?: string | null;
    salesStageLabel?: string | null;
    salesStagePercentage?: number | null;
    total: number;
    createdAt: string;
}

export interface OfferTrendData {
    date: string;
    created: number;
    sent: number;
    writtenOrderReceived: number;
}

export interface StatusDistributionData {
    salesStage: string;
    count: number;
    totalValue: number;
    label: string;
    percentage: number;
    sortOrder: number;
}

export interface FunnelStageData {
    stage: string;
    count: number;
}

export interface RevenueTrendData {
    date: string;
    revenue: number;
}

export interface OffersAnalyticsData {
    kpiCards: KpiCardData[];
    chartData: {
        offersTrend: OfferTrendData[];
        statusDistribution: StatusDistributionData[];
        conversionFunnel: FunnelStageData[];
        revenueTrend: RevenueTrendData[];
    };
    tableData: {
        topPerformers: OfferPerformer[];
        recentOffers: OfferSummary[];
    };
}
