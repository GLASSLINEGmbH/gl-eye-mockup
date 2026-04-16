import AnalyticsDashboardController from './AnalyticsDashboardController'
import StageOffersController from './StageOffersController'
import MapsAnalyticsController from './MapsAnalyticsController'

const Controllers = {
    AnalyticsDashboardController: Object.assign(AnalyticsDashboardController, AnalyticsDashboardController),
    StageOffersController: Object.assign(StageOffersController, StageOffersController),
    MapsAnalyticsController: Object.assign(MapsAnalyticsController, MapsAnalyticsController),
}

export default Controllers