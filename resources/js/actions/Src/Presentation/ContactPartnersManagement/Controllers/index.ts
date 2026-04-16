import ContactPartnerController from './ContactPartnerController'
import Api from './Api'

const Controllers = {
    ContactPartnerController: Object.assign(ContactPartnerController, ContactPartnerController),
    Api: Object.assign(Api, Api),
}

export default Controllers