import accounts from './accounts';
import ai from './ai';
import analytics from './analytics';
import auth from './auth';
import calendar from './calendar';
import catalog from './catalog';
import common from './common';
import contactPartners from './contactPartners';
import customers from './customers';
import dashboard from './dashboard';
import index from './_index';
import leads from './leads';
import mail from './mail';
import maps from './maps';
import messages from './messages';
import offers from './offers';
import passwords from './passwords';
import pdf from './pdf';
import pricing from './pricing';
import roles from './roles';
import settings from './settings';
import users from './users';
import validation from './validation';
import workspace from './workspace';

export default {
    accounts,
    ai,
    analytics,
    auth,
    calendar,
    catalog,
    common,
    contactPartners,
    customers,
    dashboard,
    index,
    leads,
    mail,
    maps,
    messages,
    offers,
    passwords,
    pdf,
    pricing,
    roles,
    settings,
    users,
    validation,
    workspace,
};

// Hot Module Replacement - reload when any locale module changes
if (import.meta.hot) {
    import.meta.hot.accept();
}
