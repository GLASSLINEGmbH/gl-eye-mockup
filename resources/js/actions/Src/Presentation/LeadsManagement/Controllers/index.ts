import LeadsController from './LeadsController'
import LeadSearchController from './LeadSearchController'

const Controllers = {
    LeadsController: Object.assign(LeadsController, LeadsController),
    LeadSearchController: Object.assign(LeadSearchController, LeadSearchController),
}

export default Controllers