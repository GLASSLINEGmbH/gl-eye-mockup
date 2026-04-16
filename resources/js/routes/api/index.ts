import customers from './customers'
import offers from './offers'
import referenceData from './reference-data'
import termsPackages from './terms-packages'
import contactPartners from './contact-partners'

const api = {
    customers: Object.assign(customers, customers),
    offers: Object.assign(offers, offers),
    referenceData: Object.assign(referenceData, referenceData),
    termsPackages: Object.assign(termsPackages, termsPackages),
    contactPartners: Object.assign(contactPartners, contactPartners),
}

export default api