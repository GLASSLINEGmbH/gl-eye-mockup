import accounts from './accounts';
import analytics from './analytics';
import auth from './auth';
import calendar from './calendar';
import catalog from './catalog';
import common from './common';
import contactPartners from './contactPartners';
import customers from './customers';
import dashboard from './dashboard';
import leads from './leads';
import maps from './maps';
import messages from './messages';
import offers from './offers';
import pdf from './pdf';
import pricing from './pricing';
import roles from './roles';
import validation from './validation';
import workspace from './workspace';

export default {
    accounts,
    analytics,
    auth,
    calendar,
    catalog,
    common,
    contactPartners,
    customers,
    dashboard,
    leads,
    maps,
    messages,
    offers,
    pdf,
    pricing,
    roles,
    validation,
    workspace,
};

// Hot Module Replacement - reload when any locale module changes
if (import.meta.hot) {
    import.meta.hot.accept();
}
