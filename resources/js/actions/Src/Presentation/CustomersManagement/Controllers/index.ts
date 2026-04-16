import Api from './Api'
import CustomerController from './CustomerController'
import CustomerSearchController from './CustomerSearchController'

const Controllers = {
    Api: Object.assign(Api, Api),
    CustomerController: Object.assign(CustomerController, CustomerController),
    CustomerSearchController: Object.assign(CustomerSearchController, CustomerSearchController),
}

export default Controllers