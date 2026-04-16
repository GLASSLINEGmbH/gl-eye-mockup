import MapController from './MapController'
import MapVisitController from './MapVisitController'
import PlannedRouteController from './PlannedRouteController'

const Controllers = {
    MapController: Object.assign(MapController, MapController),
    MapVisitController: Object.assign(MapVisitController, MapVisitController),
    PlannedRouteController: Object.assign(PlannedRouteController, PlannedRouteController),
}

export default Controllers